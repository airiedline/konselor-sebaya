<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Report;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    public function store(Request $request, Report $report)
    {
        abort_unless($report->student_id === auth()->id(), 403);
        abort_unless(
            $report->status === 'in_progress' && $report->assigned_counselor_id,
            422,
            'Jadwal baru bisa diajukan saat laporan sedang ditangani konselor.'
        );

        if ($report->schedules()->whereIn('status', ['requested', 'confirmed'])->exists()) {
            return back()->withErrors(['start_time' => 'Kamu sudah punya pengajuan jadwal yang masih aktif.']);
        }

        $data = $request->validate([
            'start_time' => 'required|date|after:now',
            'student_note' => 'nullable|string|max:255',
        ]);

        $start = Carbon::parse($data['start_time']);
        $schedule = Schedule::create([
            'counselor_id' => $report->assigned_counselor_id,
            'student_id' => auth()->id(),
            'report_id' => $report->id,
            'start_time' => $start,
            'end_time' => $start->copy()->addHour(),
            'status' => 'requested',
            'student_note' => $data['student_note'] ?? null,
        ]);

        ActivityLog::record('schedule.requested', 'schedule', $schedule->id);
        return back()->with('success', 'Pengajuan jadwal terkirim. Tunggu konfirmasi dari konselor.');
    }

    public function cancel(Schedule $schedule)
    {
        abort_unless($schedule->student_id === auth()->id(), 403);
        abort_unless(in_array($schedule->status, ['requested', 'confirmed'], true), 422);

        $schedule->update(['status' => 'cancelled']);
        ActivityLog::record('schedule.cancelled', 'schedule', $schedule->id);

        return back()->with('success', 'Jadwal dibatalkan. Kamu bisa mengajukan jadwal baru.');
    }
}