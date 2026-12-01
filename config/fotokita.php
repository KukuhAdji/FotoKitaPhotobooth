<?php

return [
    // Isi nomor asli di .env. Kosong: pengguna tetap dapat menyalin draf pesan.
    'whatsapp' => env('FOTOKITA_WHATSAPP', ''),

    // Path relatif terhadap public/. Ganti foto contoh dengan dokumentasi bisnis.
    'photos' => [
        'assets/images/photo-couple.jpg',
        'assets/images/photo-group.jpg',
        'assets/images/photo-celebration.jpg',
    ],

    'wall_photos' => [
        'assets/images/wall-01.jpg',
        'assets/images/wall-02.jpg',
        'assets/images/wall-03.jpg',
        'assets/images/wall-04.jpg',
        'assets/images/wall-05.jpg',
        'assets/images/wall-06.jpg',
        'assets/images/wall-07.jpg',
        'assets/images/wall-08.jpg',
        'assets/images/wall-09.jpg',
        'assets/images/wall-10.jpg',
    ],

    // DATA ILUSTRASI. Sesuaikan angka/klaim sebelum publikasi.
    'statistics' => [
        ['label' => 'Momen Diabadikan', 'value' => '12.500+'],
        ['label' => 'Senyum Tercipta', 'value' => '35.000+'],
        ['label' => 'Rating Kepuasan', 'value' => '4.9/5'],
        ['label' => 'Studio & Booth', 'value' => '3 Cabang'],
        ['label' => 'Pilihan Frame', 'value' => '50+'],
    ],
];
