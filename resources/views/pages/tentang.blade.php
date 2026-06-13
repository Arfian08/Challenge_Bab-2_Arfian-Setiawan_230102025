@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

    {{-- Judul Halaman --}}
    <div class="mb-5">
        <h1 class="display-6 fw-bold">Tentang Modul Ini</h1>
        <p class="text-muted fs-5">Panduan praktikum Laravel 13 untuk mahasiswa semester awal.</p>
        <hr>
    </div>

    <div class="row g-5">

        {{-- Kolom Kiri: Deskripsi --}}
        <div class="col-md-8">
            <h3 class="fw-bold mb-3">Apa Itu Modul Ini?</h3>
            <p class="lead">
                Modul Praktikum Laravel adalah panduan lengkap untuk mempelajari
                pengembangan web menggunakan framework Laravel 13.
            </p>
            <p class="text-muted">
                Modul ini dirancang untuk mahasiswa semester awal yang baru mulai belajar
                pemrograman web. Setiap bab disusun secara sistematis dengan penjelasan yang
                mudah dipahami dan contoh kode yang dapat langsung dipraktikkan.
            </p>
            <p class="text-muted">
                Pendekatan yang digunakan adalah pembelajaran berbasis praktik (hands-on
                learning), di mana setiap konsep teori langsung diikuti dengan langkah-langkah
                praktikum yang dapat dicoba secara mandiri.
            </p>

            {{-- Mata Kuliah Terkait --}}
            <h4 class="fw-bold mt-4 mb-3">Mata Kuliah Terkait</h4>
            <div class="row g-3">
                @foreach ($mataKuliah as $mk)
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded-3">
                            <span class="me-3 fs-5">📚</span>
                            <div>
                                <div class="fw-semibold">{{ $mk['nama'] }}</div>
                                <small class="text-muted">{{ $mk['sks'] }} SKS</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tim Pengajar --}}
            <h4 class="fw-bold mt-5 mb-3">Tim Pengajar</h4>
            <div class="row g-3">
                @foreach ($tim as $anggota)
                    <div class="col-md-4">
                        <div class="card text-center border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="bg-secondary bg-opacity-10 rounded-circle
                                    d-inline-flex align-items-center justify-content-center
                                    mb-3" style="width: 72px; height: 72px; font-size: 2rem;">
                                    {{ $anggota['emoji'] }}
                                </div>
                                <h6 class="card-title fw-bold mb-1">{{ $anggota['nama'] }}</h6>
                                <span class="badge bg-danger">{{ $anggota['peran'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kolom Kanan: Info Modul --}}
        <div class="col-md-4">
            <div class="card border-0 bg-dark text-white shadow sticky-top" style="top: 80px;">
                <div class="card-header bg-danger fw-bold fs-6">
                    📊 Info Modul
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Versi Laravel</span>
                        <strong>13.x</strong>
                    </li>
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Versi PHP</span>
                        <strong>8.3+</strong>
                    </li>
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Total Bab</span>
                        <strong>9 Bab</strong>
                    </li>
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Bahasa</span>
                        <strong>Indonesia</strong>
                    </li>
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Level</span>
                        <strong>Pemula</strong>
                    </li>
                    <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                        <span class="text-secondary">Edisi</span>
                        <strong>2025/2026</strong>
                    </li>
                </ul>
                <div class="card-footer bg-dark text-center">
                    <a href="{{ route('kontak') }}" class="btn btn-danger btn-sm w-100">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>

    </div>

@endsection