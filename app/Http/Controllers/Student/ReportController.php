<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Jobs\SendReportToN8n;
use App\Models\ActivityLog;
use App\Models\AiRecord;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Schedule;

class ReportController extends Controller
{

    public function create()
    {
        $categories = ReportCategory::where('is_active', true)->orderBy('name')->get();
        return view('student.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:report_categories,id',
            'title' => 'required|string|max:200',
            'story' => 'required|string|min:30|max:10000',
            'started_when' => 'nullable|string|max:150',
            'impact' => 'nullable|string|max:5000',
            'help_needed' => 'nullable|string|max:255',
            'is_urgent' => 'nullable|boolean',
        ]);

        $urgent = $request->boolean('is_urgent') || $this->containsUrgentKeyword($data);

        $record = DB::transaction(function () use ($data, $urgent) {
            $report = Report::create([
                'public_ref' => Str::random(32),
                'student_id' => auth()->id(),
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'story' => $data['story'],
                'started_when' => $data['started_when'] ?? null,
                'impact' => $data['impact'] ?? null,
                'help_needed' => $data['help_needed'] ?? null,
                'is_urgent' => $urgent,
            ]);
            return AiRecord::create(['report_id' => $report->id, 'status' => 'pending']);
        });

        ActivityLog::record('report.created', 'report', $record->report_id, ['urgent' => $urgent]);

        // Jalankan setelah respons dikirim, jadi mahasiswa tidak menunggu AI.
        SendReportToN8n::dispatchAfterResponse($record->id);

        return redirect()->route('student.reports.show', $record->report_id)
            ->with('success', 'Laporanmu sudah terkirim dan akan diperiksa oleh konselor.');
    }

    public function index()
{
    $uid = auth()->id();
    $base = Report::where('student_id', $uid);
    $stats = [
        'total' => (clone $base)->count(),
        'active' => (clone $base)->whereIn('status', ['submitted', 'in_review', 'in_progress'])->count(),
        'done' => (clone $base)->whereIn('status', ['completed', 'closed'])->count(),
    ];
    $reports = $base->with('category')->latest()->paginate(10);

    $schedules = Schedule::with('counselor', 'report')
        ->where('student_id', $uid)
        ->whereIn('status', ['requested', 'confirmed'])
        ->orderBy('start_time')->get();

    $needSchedule = Report::where('student_id', $uid)
        ->where('status', 'in_progress')
        ->whereNotNull('assigned_counselor_id')
        ->whereDoesntHave('schedules', fn ($q) => $q->whereIn('status', ['requested', 'confirmed']))
        ->get();

    return view('student.index', compact('reports', 'stats', 'schedules', 'needSchedule'));
}

public function show(Report $report)
{
    abort_unless($report->student_id === auth()->id(), 403);

    $report->load('category', 'counselor');
    $notes = $report->notes()->where('visible_to_student', true)->latest()->get();
    $schedule = $report->schedules()->with('counselor')
        ->whereIn('status', ['requested', 'confirmed'])->latest()->first();
    $canRequest = $report->status === 'in_progress' && $report->assigned_counselor_id && !$schedule;

    return view('student.show', compact('report', 'notes', 'schedule', 'canRequest'));
}

    private function containsUrgentKeyword(array $data): bool
    {
        $text = Str::lower(($data['title'] ?? '').' '.($data['story'] ?? '').' '.($data['impact'] ?? ''));
        foreach (config('counseling.urgent_keywords', []) as $kw) {
            if (str_contains($text, Str::lower($kw))) {
                return true;
            }
        }
        return false;
    }
}