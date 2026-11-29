<?php

return [
    // Isi nomor asli di .env. Kosong: pengguna tetap dapat menyalin draf pesan.
    'whatsapp' => env('FOTOKITA_WHATSAPP', ''),

    // Path relatif terhadap public/. Ganti foto contoh dengan dokumentasi bisnis.
    'photos' => [
        'images/fotokita/photo-01.jpg',
        'images/fotokita/photo-02.jpg',
        'images/fotokita/photo-03.jpg',
        'images/fotokita/photo-04.jpg',
        'images/fotokita/photo-05.jpg',
        'images/fotokita/photo-06.jpg',
    ],

    // DATA ILUSTRASI. Sesuaikan angka/klaim sebelum publikasi.
    'statistics' => [
        ['value' => '50+', 'label' => 'Events Captured'],
        ['value' => '10K+', 'label' => 'Photos Printed'],
        ['value' => '4.9/5', 'label' => 'Happy Rating'],
        ['value' => '100%', 'label' => 'Fun Guaranteed'],
        ['value' => '∞', 'label' => 'Memories to Keep'],
    ],
];
