<?php

use Illuminate\Support\Facades\Route;

// ============================================================
// Halaman Beranda
// ============================================================
Route::get('/', function () {
    $fitur = [
        ['icon' => '🚀', 'judul' => 'MVC Architecture',    'desc' => 'Struktur kode yang rapi dan terorganisir dengan pola Model-View-Controller.'],
        ['icon' => '🗄',  'judul' => 'Eloquent ORM',        'desc' => 'Akses database dengan cara yang elegan dan intuitif tanpa menulis SQL manual.'],
        ['icon' => '🎨', 'judul' => 'Blade Template',      'desc' => 'Template engine yang powerful dan fleksibel untuk tampilan yang dinamis.'],
        ['icon' => '🔐', 'judul' => 'Security',            'desc' => 'Fitur keamanan bawaan yang komprehensif melindungi aplikasi dari ancaman umum.'],
        ['icon' => '⚡', 'judul' => 'Artisan CLI',         'desc' => 'Command line tool yang mempercepat produktivitas pengembangan aplikasi.'],
        ['icon' => '📦', 'judul' => 'Package Ecosystem',   'desc' => 'Ribuan paket siap pakai dari Composer untuk memperluas fungsionalitas.'],
    ];

    return view('pages.home', compact('fitur'));
})->name('home');

// ============================================================
// Halaman Tentang
// ============================================================
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu',  'emoji' => '👩‍🏫'],
        ['nama' => 'Firayza',                 'peran' => 'Asisten Lab',      'emoji' => '👨‍💻'],
        ['nama' => 'Fahmy',                   'peran' => 'Asisten Lab',      'emoji' => '👨‍💻'],
    ];

    $mataKuliah = [
        ['nama' => 'Pemrograman Web Dasar',        'sks' => 3],
        ['nama' => 'Pemrograman Web Framework',    'sks' => 3],
        ['nama' => 'Basis Data',                   'sks' => 3],
        ['nama' => 'Rekayasa Perangkat Lunak',     'sks' => 3],
    ];

    return view('pages.tentang', compact('tim', 'mataKuliah'));
})->name('tentang');

// ============================================================
// Halaman Portofolio
// ============================================================
Route::get('/portofolio', function () {
    $proyek = [
        [
            'judul'       => 'Sistem Informasi Akademik',
            'kategori'    => 'Web App',
            'teknologi'   => ['Laravel', 'MySQL', 'Bootstrap'],
            'deskripsi'   => 'Sistem pengelolaan data akademik mahasiswa, nilai, dan jadwal kuliah.',
            'emoji'       => '🎓',
            'warna'       => 'primary',
        ],
        [
            'judul'       => 'Toko Online Sederhana',
            'kategori'    => 'E-Commerce',
            'teknologi'   => ['Laravel', 'Eloquent', 'Bootstrap'],
            'deskripsi'   => 'Aplikasi belanja online dengan fitur keranjang belanja dan manajemen produk.',
            'emoji'       => '🛒',
            'warna'       => 'success',
        ],
        [
            'judul'       => 'Blog Personal',
            'kategori'    => 'CMS',
            'teknologi'   => ['Laravel', 'Blade', 'SQLite'],
            'deskripsi'   => 'Platform blog dengan fitur manajemen artikel, kategori, dan komentar.',
            'emoji'       => '✍️',
            'warna'       => 'warning',
        ],
        [
            'judul'       => 'REST API Backend',
            'kategori'    => 'API',
            'teknologi'   => ['Laravel', 'Sanctum', 'JSON'],
            'deskripsi'   => 'Backend API untuk aplikasi mobile dengan autentikasi token berbasis Sanctum.',
            'emoji'       => '🔌',
            'warna'       => 'danger',
        ],
        [
            'judul'       => 'Dashboard Admin',
            'kategori'    => 'Admin Panel',
            'teknologi'   => ['Laravel', 'Chart.js', 'Bootstrap'],
            'deskripsi'   => 'Panel administrasi dengan visualisasi data dan manajemen pengguna.',
            'emoji'       => '📊',
            'warna'       => 'info',
        ],
        [
            'judul'       => 'Aplikasi Absensi',
            'kategori'    => 'Web App',
            'teknologi'   => ['Laravel', 'QR Code', 'MySQL'],
            'deskripsi'   => 'Sistem absensi digital menggunakan QR Code untuk mahasiswa dan dosen.',
            'emoji'       => '📋',
            'warna'       => 'secondary',
        ],
    ];

    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

// ============================================================
// Halaman Blog
// ============================================================
Route::get('/blog', function () {
    $artikel = [
        [
            'judul'     => 'Mengenal Arsitektur MVC di Laravel',
            'ringkasan' => 'MVC adalah pola arsitektur yang memisahkan logika aplikasi menjadi tiga komponen utama: Model, View, dan Controller. Pelajari bagaimana Laravel mengimplementasikannya.',
            'penulis'   => 'Dina Budhi Utami',
            'tanggal'   => '2026-06-01',
            'kategori'  => 'Tutorial',
            'emoji'     => '🏗️',
            'menit'     => 5,
        ],
        [
            'judul'     => 'Blade Template Engine: Tips dan Trik',
            'ringkasan' => 'Blade adalah template engine bawaan Laravel yang sangat powerful. Artikel ini membahas direktif-direktif penting dan cara memaksimalkan template inheritance.',
            'penulis'   => 'Firayza',
            'tanggal'   => '2026-06-02',
            'kategori'  => 'Tips',
            'emoji'     => '🎨',
            'menit'     => 7,
        ],
        [
            'judul'     => 'Eloquent ORM: Cara Elegan Akses Database',
            'ringkasan' => 'Eloquent ORM memudahkan interaksi dengan database menggunakan sintaks PHP yang intuitif. Dari query sederhana hingga relasi antar tabel, semua menjadi lebih mudah.',
            'penulis'   => 'Fahmy',
            'tanggal'   => '2026-06-03',
            'kategori'  => 'Tutorial',
            'emoji'     => '🗄️',
            'menit'     => 8,
        ],
        [
            'judul'     => 'Panduan Lengkap Routing di Laravel 13',
            'ringkasan' => 'Routing di Laravel sangat fleksibel. Artikel ini membahas route dasar, route dengan parameter, named route, route group, dan middleware.',
            'penulis'   => 'Dina Budhi Utami',
            'tanggal'   => '2026-06-04',
            'kategori'  => 'Tutorial',
            'emoji'     => '🗺️',
            'menit'     => 6,
        ],
        [
            'judul'     => 'Cara Membuat REST API dengan Laravel Sanctum',
            'ringkasan' => 'Laravel Sanctum menyediakan sistem autentikasi API yang ringan dan mudah dikonfigurasi. Pelajari cara membuat API yang aman untuk aplikasi mobile atau SPA.',
            'penulis'   => 'Fahmy',
            'tanggal'   => '2026-06-05',
            'kategori'  => 'Advanced',
            'emoji'     => '🔌',
            'menit'     => 10,
        ],
        [
            'judul'     => 'Optimasi Performa Aplikasi Laravel',
            'ringkasan' => 'Aplikasi yang lambat akan menurunkan pengalaman pengguna. Pelajari berbagai teknik optimasi seperti query caching, eager loading, dan konfigurasi server.',
            'penulis'   => 'Firayza',
            'tanggal'   => '2026-06-06',
            'kategori'  => 'Advanced',
            'emoji'     => '⚡',
            'menit'     => 9,
        ],
    ];

    $kategori = ['Semua', 'Tutorial', 'Tips', 'Advanced'];

    return view('pages.blog', compact('artikel', 'kategori'));
})->name('blog');

// ============================================================
// Halaman Kontak
// ============================================================
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// Halaman demo komponen (untuk keperluan Challenge 2)
Route::get('/demo-komponen', function () {
    return view('pages.demo-komponen');
})->name('demo-komponen');