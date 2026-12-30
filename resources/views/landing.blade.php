<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konselor Sebaya | Ruang aman untuk bercerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sobat.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1">
</head>
<body class="lp">

{{-- ===== NAVBAR ===== --}}
<header class="lp-nav" id="top">
    <div class="container lp-nav-in">
        <a class="brand" href="#beranda">Konselor Sebaya</a>

        <button class="lp-burger" type="button" data-menu aria-label="Buka menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <div class="lp-menu" id="lp-menu">
            <nav class="lp-links">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#konselor">Konselor</a>
            </nav>
            <div class="lp-auth">
                @auth
                    <a class="btn sm" href="{{ $dashboardUrl }}">Ke Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn sec sm">Keluar</button></form>
                @else
                    <a class="btn sec sm" href="{{ route('login') }}">Masuk</a>
                    <a class="btn pink sm" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>

{{-- ===== HERO ===== --}}
<section class="lp-hero" id="beranda">
    <div class="container lp-hero-grid">
        <div data-reveal>
            <span class="lp-tag">Ruang aman untuk mahasiswa</span>
            <h1>Ceritamu penting.<br><span>Kamu tidak sendirian.</span></h1>
            <p class="lp-sub">Konselor Sebaya adalah layanan pendampingan dari teman sebaya yang siap mendengarkan tanpa menghakimi. Ceritakan apa yang kamu rasakan, kapan pun kamu siap.</p>
            <div class="row">
                @auth
                    <a class="btn pink" href="{{ $dashboardUrl }}">Buka Dashboard</a>
                @else
                    <a class="btn pink" href="{{ route('register') }}">Mulai Bercerita</a>
                    <a class="btn sec" href="#alur">Lihat Alurnya</a>
                @endauth
            </div>
            <div class="lp-trust">
                <div class="lp-stack"><span>K</span><span>S</span><span>B</span><span>+</span></div>
                <span>Didampingi konselor sebaya yang siap mendengarkan</span>
            </div>
        </div>

        <div class="lp-visual" data-reveal>
            <div class="lp-float f1"><div class="ico">🔒</div><div><b>Privasi terjaga</b><span class="s">Hanya konselor yang menangani</span></div></div>
            <div class="lp-phone" aria-hidden="true">
                <div class="lp-phone-top"><span>Konselor Sebaya</span><i></i></div>
                <p class="lp-hello">Halo, Sahabat 👋<br><b>Apa kabarmu hari ini?</b></p>
                <div class="lp-phone-card">
                    <small>Cerita baru</small>
                    <b>Ceritakan apa yang sedang kamu rasakan</b>
                    <span class="lp-mini-btn">Mulai</span>
                </div>
                <div class="lp-phone-list">
                    <div class="ok"><span class="d"></span>Laporan terkirim<em>✓</em></div>
                    <div class="ok"><span class="d"></span>Diperiksa konselor<em>✓</em></div>
                    <div class="now"><span class="d"></span>Sedang ditangani<em>sekarang</em></div>
                    <div><span class="d"></span>Sudah ditangani<em>—</em></div>
                </div>
            </div>
            <div class="lp-float f2"><div class="ico">💬</div><div><b>Didampingi</b><span class="s">Teman sebaya yang peduli</span></div></div>
        </div>
    </div>
</section>

{{-- ===== PITA BIRU ===== --}}
<section class="lp-band"><div class="container">
    <div class="lp-band-in" data-reveal>
        <div class="lp-band-item"><div class="ic">✍️</div><div><h4>Bercerita dengan bebas</h4><p>Tulis dengan bahasamu sendiri. Tidak ada jawaban yang benar atau salah.</p></div></div>
        <div class="lp-band-item"><div class="ic">🤝</div><div><h4>Didampingi teman sebaya</h4><p>Konselor sebaya yang membaca, memahami, dan menindaklanjuti ceritamu.</p></div></div>
    </div>
</div></section>

{{-- ===== TENTANG KAMI ===== --}}
<section class="lp-sec" id="tentang"><div class="container lp-about">
    <div class="lp-mock" data-reveal>
        <div class="lp-mock-card">
            <h4>Laporan kamu</h4>
            <div class="muted">Pantau perkembangannya kapan saja</div>
            <div class="lp-mock-line"></div><div class="lp-mock-line s"></div>
            <div class="lp-steps-mini">
                <div class="done"><span class="c">✓</span>Dikirim</div>
                <div class="done"><span class="c">✓</span>Diperiksa</div>
                <div class="now"><span class="c">•</span>Sedang ditangani</div>
                <div><span class="c"></span>Sudah ditangani</div>
            </div>
        </div>
    </div>
    <div data-reveal>
        <span class="lp-eyebrow">Tentang Kami</span>
        <h2 class="lp-title">Apa itu <span>Konselor Sebaya?</span></h2>
        <p class="lp-lead">Konselor sebaya adalah mahasiswa yang dibekali kemampuan mendengarkan dan mendampingi teman. Karena sama-sama mahasiswa, kamu bisa bercerita dengan lebih nyaman.</p>
        <div class="lp-points">
            <div class="lp-point"><div class="n">1</div><div><h4>Didengarkan tanpa dihakimi</h4><p>Ceritamu diterima apa adanya.</p></div></div>
            <div class="lp-point"><div class="n">2</div><div><h4>Dijaga kerahasiaannya</h4><p>Ceritamu hanya dapat dibuka oleh konselor yang menanganinya.</p></div></div>
            <div class="lp-point"><div class="n">3</div><div><h4>Ditindaklanjuti</h4><p>Konselor menemanimu sampai ada langkah yang jelas.</p></div></div>
        </div>
        <div class="lp-note">Konselor sebaya bukan pengganti psikolog atau psikiater. Untuk kondisi tertentu, kamu akan diarahkan ke pihak yang berwenang.</div>
    </div>
</div></section>

{{-- ===== LAYANAN ===== --}}
<section class="lp-sec alt" id="layanan"><div class="container">
    <div class="lp-head center center" data-reveal>
        <span class="lp-eyebrow">Layanan</span>
        <h2 class="lp-title">Layanan lengkap <span>untuk mahasiswa</span></h2>
        <p class="lp-lead">Semua yang kamu butuhkan untuk bercerita dan mendapat pendampingan, dalam satu tempat.</p>
    </div>
    <div class="lp-grid3">
        <div class="lp-card" data-reveal><div class="ic">📝</div><h4>Konsultasi online</h4><p>Tulis ceritamu lewat formulir sederhana, kapan saja dan di mana saja.</p></div>
        <div class="lp-card" data-reveal><div class="ic">📍</div><h4>Pantau status laporan</h4><p>Lihat perkembangan laporanmu dari dikirim sampai sudah ditangani.</p></div>
        <div class="lp-card" data-reveal><div class="ic">✨</div><h4>Ringkasan dibantu AI</h4><p>Ceritamu diringkas satu kalimat oleh AI, lalu selalu diperiksa dan disetujui konselor.</p></div>
        <div class="lp-card" data-reveal><div class="ic">🚨</div><h4>Penanganan mendesak</h4><p>Laporan yang ditandai mendesak diprioritaskan dan ditangani oleh manusia.</p></div>
    </div>
</div></section>

{{-- ===== ALUR ===== --}}
<section class="lp-sec" id="alur"><div class="container">
    <div class="lp-head center" data-reveal>
        <span class="lp-eyebrow">Alur Konseling</span>
        <h2 class="lp-title">Empat langkah <span>sederhana</span></h2>
        <p class="lp-lead">Dari bercerita sampai mendapat pendampingan.</p>
    </div>
    <div class="lp-steps">
        <div class="lp-step" data-reveal><div class="num">1</div><h4>Daftar &amp; masuk</h4><p>Buat akun mahasiswa dengan NIM dan emailmu.</p></div>
        <div class="lp-step" data-reveal><div class="num">2</div><h4>Tulis ceritamu</h4><p>Isi formulir: apa yang terjadi, sejak kapan, dan bantuan yang kamu butuhkan.</p></div>
        <div class="lp-step" data-reveal><div class="num">3</div><h4>Konselor memeriksa</h4><p>Ringkasan dibantu AI, lalu diperiksa dan disetujui konselor.</p></div>
        <div class="lp-step" data-reveal><div class="num">4</div><h4>Pendampingan</h4><p>Konselor menindaklanjuti dan kamu memantau statusnya.</p></div>
    </div>
</div></section>

{{-- ===== CTA ===== --}}
<section class="lp-sec" style="padding-top:0"><div class="container">
    <div class="lp-cta" data-reveal>
        <h2>Kami siap membantu kamu</h2>
        <p>Apa pun yang sedang kamu hadapi, kamu boleh mulai dari mana saja.</p>
        <div class="lp-chips">
            @foreach(['Akademik', 'Pertemanan', 'Keluarga', 'Keuangan', 'Kesehatan mental', 'Perundungan'] as $t)<span>{{ $t }}</span>@endforeach
        </div>
        @auth
            <a class="btn white" href="{{ $dashboardUrl }}">Buka Dashboard</a>
        @else
            <a class="btn white" href="{{ route('register') }}">Daftar &amp; Mulai Bercerita</a>
        @endauth
    </div>
</div></section>

{{-- ===== KONSELOR ===== --}}
<section class="lp-sec alt" id="konselor"><div class="container">
    <div class="lp-head center" data-reveal>
        <span class="lp-eyebrow">Konselor</span>
        <h2 class="lp-title">Kenalan dengan <span>konselor sebaya</span></h2>
        <p class="lp-lead">Teman sebaya yang siap mendengarkan ceritamu.</p>
    </div>
    @if($counselors->count())
        <div class="lp-couns">
            @foreach($counselors as $c)
                <div class="lp-coun" data-reveal>
                    <div class="av">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</div>
                    <b>{{ $c->name }}</b>
                    <span>Konselor Sebaya</span>
                </div>
            @endforeach
        </div>
    @else
        <div class="lp-empty">Daftar konselor akan segera ditampilkan.</div>
    @endif
</div></section>

{{-- ===== PESAN ===== --}}
<section class="lp-sec"><div class="container lp-quote">
    <div class="lp-quote-main" data-reveal>
        <div class="lp-qm">“</div>
        <p>Meminta bantuan bukan tanda kamu lemah. Itu tanda kamu peduli pada dirimu sendiri.</p>
        <small>Pesan dari tim Konselor Sebaya</small>
    </div>
    <div class="lp-help" data-reveal>
        <h4>Dalam situasi mendesak?</h4>
        <p>{{ config('counseling.emergency_text') }}</p>
    </div>
</div></section>

@include('partials.chatbot')
@include('partials.footer')
<script src="{{ asset('js/landing.js') }}"></script>
<script src="{{ asset('js/sobat.js') }}"></script>
</body>
</html>