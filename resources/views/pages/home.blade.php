@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Hero Section --}}
    <div class="p-5 mb-5 bg-dark text-white rounded-4 shadow">
        <div class="py-2">
            <h1 class="display-5 fw-bold text-danger">🎓 Belajar Laravel 13</h1>
            <p class="col-md-8 fs-5 text-secondary">
                Selamat datang di modul praktikum Laravel. Mari belajar membangun
                aplikasi web modern dengan framework PHP terpopuler di dunia!
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-danger btn-lg" href="{{ route('portofolio') }}">
                    Lihat Portofolio →
                </a>
                <a class="btn btn-outline-light btn-lg" href="{{ route('tentang') }}">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>

    {{-- Judul Fitur --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold">Kenapa Laravel?</h2>
        <p class="text-muted">Framework PHP yang lengkap dan siap untuk produksi</p>
    </div>

    {{-- Fitur Cards --}}
    <div class="row g-4">
        @foreach ($fitur as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="fs-2 mb-3">{{ $item['icon'] }}</div>
                        <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                        <p class="card-text text-muted">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- CTA Banner --}}
    <div class="mt-5 p-4 bg-danger text-white rounded-4 text-center shadow">
        <h3 class="fw-bold">Siap Mulai Belajar?</h3>
        <p class="mb-3">Ikuti modul ini langkah demi langkah dan bangun proyek nyata.</p>
        <a href="{{ route('blog') }}" class="btn btn-light btn-lg fw-bold">
            Baca Artikel Terbaru
        </a>
    </div>

@endsection

@push('styles')
<style>
    .card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,.12) !important; }
</style>
@endpush