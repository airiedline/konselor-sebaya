@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
<div class="card" style="border-left:4px solid var(--warn)">
    <strong>Dalam situasi mendesak?</strong>
    <div class="muted">{{ config('counseling.emergency_text') }}</div>
</div>
<div class="card">
    <h2>Form Konsultasi</h2>
    <p class="muted">Ceritakan dengan bahasamu sendiri. Sebisa mungkin hindari menulis nama lengkap orang lain.</p>
    <form method="POST" action="{{ route('student.reports.store') }}">
        @csrf
        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <label>Judul</label><input name="title" value="{{ old('title') }}" required maxlength="200">
        <label>Ceritakan permasalahanmu</label><textarea name="story" required minlength="30">{{ old('story') }}</textarea>
        <label>Sejak kapan hal ini terjadi?</label><input name="started_when" value="{{ old('started_when') }}" placeholder="mis. sejak 2 bulan lalu">
        <label>Dampaknya terhadapmu</label><textarea name="impact">{{ old('impact') }}</textarea>
        <label>Bantuan yang kamu butuhkan</label><input name="help_needed" value="{{ old('help_needed') }}" placeholder="mis. ingin didengarkan, butuh saran">
        <label><input type="checkbox" name="is_urgent" value="1" style="width:auto" @checked(old('is_urgent'))> Saya merasa situasinya mendesak</label>
        <div class="row"><button class="btn">Kirim Laporan</button><a class="btn sec" href="{{ route('student.dashboard') }}">Batal</a></div>
    </form>
</div>
@endsection