<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Jobs\SendReportToN8n;
use App\Models\ActivityLog;
use App\Models\AiRecord;
use App\Models\CounselingNote;
use App\Models\Report;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /** Laporan yang boleh dilihat konselor: belum ditugaskan atau ditugaskan ke dirinya. */
    private function visible()
    {
        return Report::where(function ($q) {
            $q->whereNull('assigned_counselor_id')->orWhere('assigned_counselor_id', auth()->id());
        });
    }

    private function authorizeReport(Report $report): void
    {
        abort_unless(
            is_null($report->assigned_counselor_id) || $report->assigned_counselor_id === auth()->id(),
            403
        );
    }

    public function index(Request $request)
    {
        $stats = [
            'total' => $this->visible()->count(),
            'unreviewed' => $this->visible()->where('status', 'submitted')->count(),
            'handling' => $this->visible()->whereIn('status', ['in_review', 'in_progress'])->count(),
            'done' => $this->visible()->whereIn('status', ['completed', 'closed'])->count(),
        ];

        $reports = $this->visible()
            ->with('category', 'student', 'latestAi')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('is_urgent')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $scheduleRequests = Schedule::with('student', 'report')
            ->where('counselor_id', auth()->id())->where('status', 'requested')
            ->orderBy('start_time')->get();

        $upcoming = Schedule::with('student', 'report')
            ->where('counselor_id', auth()->id())->where('status', 'confirmed')
            ->where('start_time', '>=', now())->orderBy('start_time')->limit(5)->get();

        return view('counselor.index', compact('stats', 'reports', 'scheduleRequests', 'upcoming'));
    }

    public function show(Report $report)
    {
        $this->authorizeReport($report);
        $report->load('category', 'student', 'counselor', 'notes.counselor');
        $ai = $report->latestAi;
        $schedules = $report->schedules()->with('student')->latest()->get();

        return view('counselor.show', compact('report', 'ai', 'schedules'));
    }

    public function claim(Report $report)
    {
        $this->authorizeReport($report);
        if (is_null($report->assigned_counselor_id)) {
            $report->update(['assigned_counselor_id' => auth()->id(), 'status' => 'in_review']);
            ActivityLog::record('report.claimed', 'report', $report->id);
        }
        return back()->with('success', 'Laporan diambil.');
    }

    public function updateStatus(Request $request, Report $report)
    {
        $this->authorizeReport($report);
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Report::STATUS_LABELS))]]);

        $old = $report->status;
        $report->update($data + ['assigned_counselor_id' => $report->assigned_counselor_id ?? auth()->id()]);
        ActivityLog::record('report.status_changed', 'report', $report->id, ['from' => $old, 'to' => $data['status']]);

        return back()->with('success', 'Status diubah menjadi "'.Report::STATUS_LABELS[$data['status']].'".');
    }

    public function retryAi(Report $report)
    {
        $this->authorizeReport($report);

        // Permintaan lama yang macet ditandai gagal agar tidak membingungkan.
        $report->aiRecords()->where('status', 'pending')
            ->update(['status' => 'failed', 'error_message' => 'Digantikan oleh permintaan baru']);

        $next = ($report->aiRecords()->max('version') ?? 0) + 1;
        $record = AiRecord::create(['report_id' => $report->id, 'version' => $next, 'status' => 'pending']);
        ActivityLog::record('ai.retry', 'report', $report->id, ['version' => $next]);

        SendReportToN8n::dispatchAfterResponse($record->id);
        return back()->with('success', 'Permintaan ringkasan AI dikirim. Muat ulang halaman beberapa saat lagi.');
    }

    public function saveAi(Request $request, AiRecord $record)
    {
        $this->authorizeReport($record->report);
        abort_unless($record->status === 'draft', 422, 'Hanya draft yang bisa diedit.');

        $this->fillSummary($request, $record);
        ActivityLog::record('ai.edited', 'ai_record', $record->id);

        return back()->with('success', 'Perubahan disimpan.');
    }

    public function approveAi(Request $request, AiRecord $record)
    {
        $report = $record->report;
        $this->authorizeReport($report);
        abort_unless($record->status === 'draft', 422, 'Hanya draft yang bisa disetujui.');

        $this->fillSummary($request, $record);
        $record->refresh();

        DB::transaction(function () use ($record, $report) {
            $record->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            CounselingNote::create([
                'report_id' => $report->id,
                'ai_record_id' => $record->id,
                'counselor_id' => auth()->id(),
                'content' => $this->buildNoteContent($record),
                'visible_to_student' => false,
            ]);

            $report->update([
                'assigned_counselor_id' => $report->assigned_counselor_id ?? auth()->id(),
                'status' => in_array($report->status, ['submitted', 'in_review']) ? 'in_progress' : $report->status,
            ]);
        });

        ActivityLog::record('ai.approved', 'ai_record', $record->id);
        return back()->with('success', 'Ringkasan disetujui dan disimpan sebagai catatan resmi.');
    }

    public function rejectAi(AiRecord $record)
    {
        $this->authorizeReport($record->report);
        abort_unless($record->status === 'draft', 422);

        $record->update(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()]);
        ActivityLog::record('ai.rejected', 'ai_record', $record->id);

        return back()->with('success', 'Ringkasan ditolak. Kamu bisa meminta AI memproses ulang atau menulis catatan manual.');
    }

    /** Catatan penanganan yang ditulis konselor sendiri (bukan dari AI). */
    public function addNote(Request $request, Report $report)
    {
        $this->authorizeReport($report);
        $data = $request->validate([
            'content' => 'required|string|max:5000',
            'visible_to_student' => 'nullable|boolean',
        ]);

        if (is_null($report->assigned_counselor_id)) {
            $report->update(['assigned_counselor_id' => auth()->id()]);
        }

        $note = CounselingNote::create([
            'report_id' => $report->id,
            'counselor_id' => auth()->id(),
            'content' => $data['content'],
            'visible_to_student' => $request->boolean('visible_to_student'),
        ]);

        ActivityLog::record('note.added', 'counseling_note', $note->id, ['visible' => $note->visible_to_student]);
        return back()->with('success', 'Catatan penanganan disimpan.');
    }

    private function fillSummary(Request $request, AiRecord $record): void
    {
        $data = $request->validate([
            'summary' => 'required|string|max:1500',
            'key_points' => 'nullable|string|max:5000',
            'student_efforts' => 'nullable|string|max:5000',
            'unconfirmed_info' => 'nullable|string|max:5000',
        ]);

        $lines = fn (?string $t) => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $t))));

        $record->update([
            'summary' => trim($data['summary']),
            'key_points' => $lines($data['key_points'] ?? ''),
            'student_efforts' => $lines($data['student_efforts'] ?? ''),
            'unconfirmed_info' => $lines($data['unconfirmed_info'] ?? ''),
        ]);
    }

    private function buildNoteContent(AiRecord $r): string
    {
        $list = fn (?array $a, string $empty = 'Belum disebutkan') => $a ? '- '.implode("\n- ", $a) : $empty;

        return "RINGKASAN\n{$r->summary}"
            ."\n\nPOIN PENTING\n".$list($r->key_points)
            ."\n\nUPAYA YANG SUDAH DILAKUKAN MAHASISWA\n".$list($r->student_efforts)
            ."\n\nPERLU DIKONFIRMASI\n".$list($r->unconfirmed_info, 'Tidak ada');
    }
}