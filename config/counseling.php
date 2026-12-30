<?php

return [
    // Penanda awal laporan mendesak. Hanya alat bantu, keputusan tetap di konselor.
    'urgent_keywords' => [
        'bunuh diri', 'mengakhiri hidup', 'menyakiti diri', 'tidak ingin hidup',
        'kekerasan', 'dilecehkan', 'diperkosa', 'diancam',
    ],

    // Sesuaikan dengan kebijakan/kontak darurat kampus Anda.
    'emergency_text' => 'Jika kamu atau orang lain dalam bahaya sekarang, segera hubungi orang terdekat, '
        .'layanan darurat setempat, atau konselor/petugas kampus yang bertugas. '
        .'089662330388',

                'institution' => [
            'name' => 'Konselor Sebaya',
            'address' => 'Jl. Ni Saja Hidup Ini',
            'email' => 'konselor.ac.id',
        ],

        // Kosongkan link jika tidak dipakai. Link kosong tidak ditampilkan.
        'socials' => [
            'Instagram' => '',
            'TikTok'    => '',
            'YouTube'   => '',
            'WhatsApp'  => 'https://wa.me/6289662330388',
        ],

        // Kata kunci krisis khusus chatbot. Jika cocok, balasan tetap disertai info darurat dari sistem.
        'chatbot_crisis_keywords' => [
            'bunuh diri', 'mengakhiri hidup', 'menyakiti diri', 'melukai diri',
            'tidak ingin hidup', 'ingin mati', 'pengen mati', 'lebih baik mati', 'self harm',
        ],

                'chatbot_fallback' => 'Maaf, aku sedang tidak bisa membalas sekarang. Kamu tetap bisa menulis ceritamu lewat tombol Daftar atau Masuk, dan konselor sebaya akan membacanya. Kalau situasinya mendesak, segera hubungi orang terdekat atau konselor kampus.',
];
