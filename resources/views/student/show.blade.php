@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')

@if($canRequest)
<div class="invite" id="jadwal">
    <h3>Konselor sudah menangani laporanmu 💙</h3>
    <p class="muted">Yuk, ajukan jadwal konsultasi. Pilih waktu yang kamu inginkan, konselor bisa menyesuaikannya.</p>
    <form method="POST" action="{{ route('student.schedules.store', $report) }}">
        @csrf
        <div class="grid g2">
            <div><label>Tanggal &amp; jam</label>
                <input type="datetime-local" name="start_time" min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" value="{{ old('start_time') }}" required></div>
            <div><label>Catatan (opsional)</label>
                <input name="student_note" maxlength="255" value="{{ old('student_note') }}" placeholder="mis. lebih nyaman sore hari"></div>
        </div>
        <button class="btn pink" style="margin-top:1rem">Ajukan Jadwal</button>
    </form>
</div>
@endif

@if($schedule)
<div class="card" id="jadwal"><h3>Jadwal Konsultasi</h3>@include('partials.schedule-student', ['s' => $schedule])</div>
@endif

<div class="card">
    <h2>{{ $report->title }} @if($report->is_urgent)<span class="badge urgent">Mendesak</span>@endif</h2>
    <p class="muted">{{ $report->category->name }} · {{ $report->created_at->format('d M Y H:i') }} · <span class="badge">{{ $report->statusLabel() }}</span></p>
    <p class="muted">Konselor: {{ $report->counselor->name ?? 'Belum ditentukan' }}</p>
    <h3>Ceritamu</h3>
    @include('partials.story', ['text' => $report->story])
    @if($report->started_when)<p><b>Sejak kapan:</b> {{ $report->started_when }}</p>@endif
    @if($report->impact)<p><b>Dampak:</b> <span class="pre">{{ $report->impact }}</span></p>@endif
    @if($report->help_needed)<p><b>Bantuan dibutuhkan:</b> {{ $report->help_needed }}</p>@endif
</div>

@if($notes->count())
<div class="card"><h3>Catatan dari Konselor</h3>
    @foreach($notes as $n)<div class="pre">{{ $n->content }}</div><hr>@endforeach
</div>
@endif
<a class="btn sec" href="{{ route('student.dashboard') }}">Kembali</a>
@endsection