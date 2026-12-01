<?php

return [
    // Isi nomor asli di .env. Kosong: pengguna tetap dapat menyalin draf pesan.
    'whatsapp' => env('FOTOKITA_WHATSAPP', ''),

    // Data kontak & media sosial sementara (dummy) untuk halaman /contact.
    // Ganti via .env atau langsung di array ini saat nomor WA, email, IG, & TikTok resmi tersedia.
    'contact' => [
        'whatsapp' => env('FOTOKITA_CONTACT_WHATSAPP', env('FOTOKITA_WHATSAPP', '6281234567890')),
        'whatsapp_display' => env('FOTOKITA_CONTACT_WHATSAPP_DISPLAY', '0812-3456-7890'),
        'email' => env('FOTOKITA_CONTACT_EMAIL', 'kerjasama@fotokitaphotobooth.id'),
        'instagram' => [
            'handle' => env('FOTOKITA_INSTAGRAM_HANDLE', '@fotokitaphotobooth'),
            'url' => env('FOTOKITA_INSTAGRAM_URL', 'https://www.instagram.com/fotokitaphotobooth/'),
        ],
        'tiktok' => [
            'handle' => env('FOTOKITA_TIKTOK_HANDLE', '@fotokitaphotobooth'),
            'url' => env('FOTOKITA_TIKTOK_URL', 'https://www.tiktok.com/@fotokitaphotobooth'),
        ],
    ],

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

    // Daftar foto untuk halaman /gallery (gaya masonry multi-kolom).
    'gallery_photos' => [
        [
            'src' => 'assets/images/photo-couple.jpg',
            'alt' => 'Pasangan berpose hangat di sesi self photobooth FotoKita',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/wall-01.jpg',
            'alt' => 'Ekspresi ceria di depan tirai studio FotoKita',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/photo-group.jpg',
            'alt' => 'Keseruan sahabat berfoto bersama dalam satu frame',
            'category' => 'friends',
            'tag' => 'Bestie & Group',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/wall-02.jpg',
            'alt' => 'Pose spontan bersama teman di studio FotoKita',
            'category' => 'friends',
            'tag' => 'Bestie & Group',
            'ratio' => 'classic',
        ],
        [
            'src' => 'assets/images/photo-01.jpg',
            'alt' => 'Tamu menikmati sesi event photobooth di acara spesial',
            'category' => 'event',
            'tag' => 'Event Photobooth',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/wall-03.jpg',
            'alt' => 'Momen tawa lepas saat sesi foto studio',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/photo-celebration.jpg',
            'alt' => 'Perayaan momen bahagia di resepsi dan pesta bersama FotoKita',
            'category' => 'event',
            'tag' => 'Event Photobooth',
            'ratio' => 'classic',
        ],
        [
            'src' => 'assets/images/wall-04.jpg',
            'alt' => 'Gaya kasual di sesi self studio FotoKita',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/photo-02.jpg',
            'alt' => 'Kenangan manis pasangan dengan cetakan foto instan',
            'category' => 'friends',
            'tag' => 'Bestie & Group',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/wall-05.jpg',
            'alt' => 'Momen akrab bersama sahabat di bilik foto',
            'category' => 'friends',
            'tag' => 'Bestie & Group',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/wall-06.jpg',
            'alt' => 'Potret ekspresif di studio FotoKita',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'classic',
        ],
        [
            'src' => 'assets/images/photo-03.jpg',
            'alt' => 'Kemeriahan tamu di booth acara pernikahan dan gathering',
            'category' => 'event',
            'tag' => 'Event Photobooth',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/wall-07.jpg',
            'alt' => 'Tawa hangat tamu saat berpose di event photobooth',
            'category' => 'event',
            'tag' => 'Event Photobooth',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/wall-08.jpg',
            'alt' => 'Pose seru bareng geng sahabat di FotoKita',
            'category' => 'friends',
            'tag' => 'Bestie & Group',
            'ratio' => 'tall',
        ],
        [
            'src' => 'assets/images/wall-09.jpg',
            'alt' => 'Sesi foto mandiri yang santai dan personal',
            'category' => 'studio',
            'tag' => 'Self Photobooth',
            'ratio' => 'medium',
        ],
        [
            'src' => 'assets/images/wall-10.jpg',
            'alt' => 'Kenang-kenangan acara spesial bersama tim FotoKita',
            'category' => 'event',
            'tag' => 'Event Photobooth',
            'ratio' => 'classic',
        ],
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
