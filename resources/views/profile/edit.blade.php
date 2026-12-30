@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
@php($roleLabel = ['student' => 'Mahasiswa', 'counselor' => 'Konselor', 'admin' => 'Admin'][$user->role] ?? $user->role)

<div class="grid g2">

    {{-- DATA PROFIL --}}
    <div class="card">
        <div class="profile-head">
            <div class="avatar" style="margin:0">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
                <h3 style="margin:0">{{ $user->name }}</h3>
                <span class="badge">{{ $roleLabel }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PUT')

            <label>Nama</label>
            <input name="name" value="{{ old('name', $user->name) }}" required maxlength="100">

            <label>Email</label>
            <input type="email" id="profile-email" name="email" value="{{ old('email', $user->email) }}"
                   data-original="{{ $user->email }}" required maxlength="150">

            <div id="emailConfirm" @if(old('email', $user->email) === $user->email && !$errors->has('email_password')) hidden @endif>
                <label>Password saat ini <span class="muted">(untuk konfirmasi ganti email)</span></label>
                @include('partials.password', ['name' => 'email_password', 'autocomplete' => 'current-password'])
            </div>

            @if($user->isStudent())
                <label>NIM</label>
                <input value="{{ $user->student_id }}" disabled>
            @endif

            @if($user->isCounselor())
                <label>No. WhatsApp</label>
                <input value="{{ $user->phone ?: 'Belum diisi' }}" disabled>
                <div class="muted">Nomor WhatsApp diatur oleh admin.</div>
            @endif

            <button class="btn block">Simpan Perubahan</button>
        </form>
    </div>

    {{-- GANTI PASSWORD --}}
    <div class="card">
        <h3>Ganti Password</h3>
        <p class="muted">Gunakan password yang kuat dan jangan dibagikan ke siapa pun.</p>

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf @method('PUT')

            <label>Password saat ini</label>
            @include('partials.password', ['name' => 'current_password', 'required' => true, 'autocomplete' => 'current-password'])

            <label>Password baru (min. 8 karakter)</label>
            @include('partials.password', ['name' => 'password', 'required' => true, 'minlength' => 8, 'autocomplete' => 'new-password'])

            <label>Ulangi password baru</label>
            @include('partials.password', ['name' => 'password_confirmation', 'required' => true, 'autocomplete' => 'new-password'])

            <button class="btn block">Ganti Password</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const email = document.getElementById('profile-email');
    const box = document.getElementById('emailConfirm');
    const original = email.dataset.original.toLowerCase();
    // Kolom password muncul hanya saat email diubah
    email.addEventListener('input', () => { box.hidden = email.value.trim().toLowerCase() === original; });
});
</script>
@endsection