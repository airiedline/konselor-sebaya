<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Konselor Sebaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1">
</head>
<body>
<header class="topbar"><div class="container bar">
    <a class="brand" href="{{ route('home') }}">Konselor Sebaya</a>
    <button class="burger" type="button" data-menu aria-label="Buka menu" aria-expanded="false" aria-controls="appmenu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <div class="menu" id="appmenu">
    <nav class="nav">
        @auth
            @if(auth()->user()->isStudent())
                <a href="{{ route('student.dashboard') }}">Beranda</a>
                <a href="{{ route('student.reports.create') }}">Buat Laporan</a>
            @elseif(auth()->user()->isCounselor())
                <a href="{{ route('counselor.dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.users.index') }}">Pengguna</a>
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
            @endif
            <a href="{{ route('home') }}#tentang">Tentang Kami</a>
            <a href="{{ route('home') }}#layanan">Layanan</a>
            <a href="{{ route('home') }}#konselor">Konselor</a>
        @endauth
    </nav>
    @auth
        <div class="who">
            <a class="who-link" href="{{ route('profile.edit') }}" title="Profil saya">{{ auth()->user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn sec sm">Keluar</button></form>
        </div>
    @else
        <div class="who">
            <a class="btn sec sm" href="{{ route('login') }}">Masuk</a>
            <a class="btn sm" href="{{ route('register') }}">Daftar</a>
        </div>
    @endauth
    </div>
</div></header>

@if(session('success') || $errors->any())
<div class="container">
    @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
</div>
@endif

<main class="@yield('main_class', 'container page')">
    @yield('content')
</main>

@include('partials.footer')
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>