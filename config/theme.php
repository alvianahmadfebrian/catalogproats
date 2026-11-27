<?php // filename: config/theme.php
/**
 * Konfigurasi tema Proats E-Catalog
 * Tiket   : WA-B21A6F
 * Perihal : Perubahan warna situs dari oranye ke biru tua
 */

return [
    // Tema yang aktif digunakan situs
    'active' => 'darkblue',

    'themes' => [
        'darkblue' => [
            'name'        => 'Proats Dark Blue',
            'css'         => 'assets/css/theme-darkblue.css',
            'color'       => '#0B2545', // biru tua utama (pengganti oranye)
            'color_alt'   => '#13315C', // biru tua sekunder
            'color_light' => '#1B4B8F', // biru terang (hover)
            'accent'      => '#3E7CB1', // aksen / border
            'text_on'     => '#FFFFFF', // teks di atas warna utama
        ],
    ],

    'brand' => [
        'name' => 'Proats Music Center',
        'logo' => 'assets/img/logo-proats.png',
    ],
];
