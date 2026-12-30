@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="grid g3">
    <div class="card stat"><b>{{ $users['student'] ?? 0 }}</b>Mahasiswa</div>
    <div class="card stat"><b>{{ $users['counselor'] ?? 0 }}</b>Konselor</div>
    <div class="card stat"><b>{{ $byStatus->sum() }}</b>Total laporan</div>
</div>
<div class="grid g2">
    <div class="card"><h3>Laporan per status</h3>
        <table>@foreach(\App\Models\Report::STATUS_LABELS as $k=>$v)<tr><td>{{ $v }}</td><td>{{ $byStatus[$k] ?? 0 }}</td></tr>@endforeach</table>
    </div>
    <div class="card"><h3>Laporan per kategori</h3>
        <table>@foreach($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->reports_count }}</td></tr>@endforeach</table>
    </div>
</div>
<p class="muted">Admin hanya melihat data agregat, bukan isi laporan.</p>
@endsection