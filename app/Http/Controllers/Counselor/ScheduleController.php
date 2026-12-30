<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    public function confirm(Request $request, Schedule $schedule)
    {
        abort_unless($schedule->counselor_id === auth()->id(), 403);
        abort_unless($schedule->status === 'requested', 422, 'Pengajuan ini sudah diproses.');

        $data = $request->validate(['start_time' => 'required|date|after:now']);
        $start = Carbon::parse($data['start_time']);

        $schedule->update([
            'start_time' => $start,
            'end_time' => $start->copy()->addHour(),
            'status' => 'confirmed',
        ]);

        ActivityLog::record('schedule.confirmed', 'schedule', $schedule->id);
        return back()->with('success', 'Jadwal dikonfirmasi. Mahasiswa kini bisa melihat nomor WhatsApp-mu.');
    }

    public function decline(Schedule $schedule)
    {
        abort_unless($schedule->counselor_id === auth()->id(), 403);
        abort_unless($schedule->status === 'requested', 422, 'Pengajuan ini sudah diproses.');

        $schedule->update(['status' => 'cancelled']);
        ActivityLog::record('schedule.declined', 'schedule', $schedule->id);

        return back()->with('success', 'Pengajuan jadwal ditolak. Mahasiswa bisa mengajukan waktu lain.');
    }
}