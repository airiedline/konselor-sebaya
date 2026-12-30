@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="auth-card">
    <h2>Buat akun mahasiswa</h2>
    <p class="muted">Isi data berikut untuk mulai.</p>
    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <label>Nama</label><input name="name" value="{{ old('name') }}" required>
        <label>NIM</label><input name="student_id" value="{{ old('student_id') }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password (min. 8 karakter)</label>
        @include('partials.password', ['name' => 'password', 'required' => true, 'minlength' => 8, 'autocomplete' => 'new-password'])
        <label>Ulangi password</label>
        @include('partials.password', ['name' => 'password_confirmation', 'required' => true, 'autocomplete' => 'new-password'])
        <button class="btn block">Daftar</button>
    </form>
    <p class="muted center" style="margin-top:1rem">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection