@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')

    {{-- Judul Halaman --}}
    <div class="mb-5">
        <h1 class="display-6 fw-bold">Portofolio Proyek</h1>
        <p class="text-muted fs-5">Kumpulan proyek yang dibangun selama mempelajari Laravel.</p>
        <hr>
    </div>

    {{-- Grid Proyek --}}
    <div class="row g-4">
        @foreach ($proyek as $item)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    {{-- Header Kartu --}}
                    <div class="card-header bg-{{ $item['warna'] }} bg-opacity-10
                        border-0 d-flex align-items-center gap-2 py-3">
                        <span class="fs-3">{{ $item['emoji'] }}</span>
                        <div>
                            <span class="badge bg-{{ $item['warna'] }}">
                                {{ $item['kategori'] }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                        <p class="card-text text-muted">{{ $item['deskripsi'] }}</p>

                        {{-- Teknologi yang Digunakan --}}
                        <div class="d-flex flex-wrap gap-1 mt-3">
                            @foreach ($item['teknologi'] as $tech)
                                <span class="badge bg-secondary bg-opacity-10
                                    text-secondary border">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-0 p-4 pt-0">
                        <button class="btn btn-{{ $item['warna'] }} btn-sm w-100" disabled>
                            Lihat Detail (Coming Soon)
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Total Proyek --}}
    <div class="mt-5 text-center text-muted">
        <small>Menampilkan {{ count($proyek) }} proyek</small>
    </div>

@endsection

@push('styles')
<style>
    .card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,.12) !important; }
</style>
@endpush