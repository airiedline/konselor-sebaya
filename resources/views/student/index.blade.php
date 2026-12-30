@extends('layouts.app')
@section('title', 'Beranda Mahasiswa')
@section('content')

@foreach($needSchedule as $r)
<div class="invite">
    <b>Laporan “{{ $r->title }}” sedang ditangani 💙</b>
    <p class="muted" style="margin:.3rem 0 .8rem">Yuk, ajukan jadwal konsultasi dengan konselormu.</p>
    <a class="btn pink sm" href="{{ route('student.reports.show', $r) }}#jadwal">Ajukan Jadwal</a>
</div>
@endforeach

<div class="grid g3">
    <div class="card stat"><b>{{ $stats['total'] }}</b>Total laporan</div>
    <div class="card stat"><b>{{ $stats['active'] }}</b>Sedang diproses</div>
    <div class="card stat"><b>{{ $stats['done'] }}</b>Selesai</div>
</div>

@if($schedules->count())
<div class="card">
    <h3>Jadwal Konsultasi</h3>
    @foreach($schedules as $s)@include('partials.schedule-student', ['s' => $s])@endforeach
</div>
@endif

<div class="card">
    <div class="row" style="justify-content:space-between;margin-top:0">
        <h3 style="margin:0">Riwayat Laporan</h3>
        <a class="btn" href="{{ route('student.reports.create') }}">+ Buat Laporan</a>
    </div>
    <div class="tbl"><table class="rt">
        <thead><tr><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($reports as $r)
        <tr>
            <td data-label="Tanggal">{{ $r->created_at->format('d M Y') }}</td>
            <td data-label="Judul">{{ $r->title }}</td>
            <td data-label="Kategori">{{ $r->category->name }}</td>
            <td data-label="Status"><span class="badge">{{ $r->statusLabel() }}</span></td>
            <td data-label=""><a class="btn sec sm" href="{{ route('student.reports.show', $r) }}">Lihat</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="muted">Belum ada laporan.</td></tr>
        @endforelse
    </tbody></table></div>
    {{ $reports->links() }}
</div>
@endsection