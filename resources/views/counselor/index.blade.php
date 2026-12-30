@extends('layouts.app')
@section('title', 'Dashboard Konselor')
@section('content')
<div class="grid g3">
    <div class="card stat"><b>{{ $stats['total'] }}</b>Total laporan masuk</div>
    <div class="card stat"><b>{{ $stats['unreviewed'] }}</b>Belum diperiksa</div>
    <div class="card stat"><b>{{ $stats['handling'] }}</b>Sedang ditangani</div>
    <div class="card stat"><b>{{ $stats['done'] }}</b>Sudah ditangani</div>
</div>

@if($scheduleRequests->count())
<div class="card">
    <h3>Permintaan Jadwal <span class="badge urgent">{{ $scheduleRequests->count() }}</span></h3>
    @foreach($scheduleRequests as $s)
    <div class="sched">
        <div>
            <b>{{ $s->student->name }}</b> ingin berkonsultasi pada <b>{{ $s->start_time->translatedFormat('l, d M Y · H:i') }}</b>
            <div class="muted">Laporan: {{ $s->report?->title ?? '-' }}</div>
        </div>
        <a class="btn sm" href="{{ route('counselor.reports.show', $s->report_id) }}#jadwal">Tinjau &amp; konfirmasi</a>
    </div>
    @endforeach
</div>
@endif

@if($upcoming->count())
<div class="card">
    <h3>Jadwal Mendatang</h3>
    @foreach($upcoming as $s)
    <div class="sched">
        <div><b>{{ $s->start_time->translatedFormat('l, d M Y · H:i') }}</b> · {{ $s->student->name }}</div>
        <a href="{{ route('counselor.reports.show', $s->report_id) }}">Buka laporan</a>
    </div>
    @endforeach
</div>
@endif

<div class="card">
    <form method="GET" class="row" style="margin-top:0">
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach(\App\Models\Report::STATUS_LABELS as $k => $v)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>@endforeach
        </select>
    </form>
    <div class="tbl"><table class="rt">
        <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Ringkasan AI</th><th></th></tr></thead><tbody>
        @forelse($reports as $r)
        <tr>
            <td data-label="Tanggal">{{ $r->created_at->format('d M H:i') }}</td>
            <td data-label="Mahasiswa">{{ $r->student->name }}</td>
            <td data-label="Judul">@if($r->is_urgent)<span class="badge urgent">Mendesak</span> @endif{{ $r->title }}</td>
            <td data-label="Kategori">{{ $r->category->name }}</td>
            <td data-label="Status"><span class="badge">{{ $r->statusLabel() }}</span></td>
            <td data-label="Ringkasan AI">{{ $r->latestAi?->status ?? '-' }}</td>
            <td data-label=""><a class="btn sec sm" href="{{ route('counselor.reports.show', $r) }}">Buka</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="muted">Belum ada laporan.</td></tr>
        @endforelse
    </tbody></table></div>
    {{ $reports->links() }}
</div>
@endsection