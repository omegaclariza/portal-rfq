<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Perusahaan & Situs
    |--------------------------------------------------------------------------
    |
    | Konfigurasi ini dibaca langsung dari file .env agar mudah disesuaikan
    | oleh pengguna untuk judul tab, navbar, footer, dan kop SPH PDF.
    |
    */
    'name'     => env('SITE_NAME', env('APP_NAME', 'Nama Perusahaan Anda')),
    'tagline'  => env('SITE_TAGLINE', 'Alat Survei dan Perlengkapan Proyek'),
    'email'    => env('SITE_EMAIL', 'kontak@geoprima-survei.co.id'),
    'phone'    => env('SITE_PHONE', '021-87654321'),
    'address'  => env('SITE_ADDRESS', 'Jl. Industri Raya No. 45, Kawasan Niaga Cikarang, Jawa Barat 17530'),
];
