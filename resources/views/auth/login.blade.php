@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="auth-card">
    <h2>Selamat datang kembali</h2>
    <p class="muted">Masuk untuk melanjutkan.</p>
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label>Password</label>
        @include('partials.password', ['name' => 'password', 'required' => true, 'autocomplete' => 'current-password'])
        <label class="check" style="margin-top:.8rem"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="btn block">Masuk</button>
    </form>
    <p class="muted center" style="margin-top:1rem">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection