@extends('layouts.app')

@section('title', 'Blog')

@section('content')

    {{-- Judul Halaman --}}
    <div class="mb-5">
        <h1 class="display-6 fw-bold">Blog & Artikel</h1>
        <p class="text-muted fs-5">Kumpulan tulisan seputar pengembangan web dengan Laravel.</p>
        <hr>
    </div>

    <div class="row g-4">

        {{-- Kolom Kiri: Daftar Artikel --}}
        <div class="col-md-8">
            @foreach ($artikel as $post)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3">

                            {{-- Emoji Artikel --}}
                            <div class="bg-danger bg-opacity-10 rounded-3 p-3 fs-3
                                flex-shrink-0 text-center" style="width: 60px; height: 60px;
                                line-height: 1;">
                                {{ $post['emoji'] }}
                            </div>

                            <div class="flex-grow-1">
                                {{-- Kategori dan Meta --}}
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-danger bg-opacity-10
                                        text-danger">
                                        {{ $post['kategori'] }}
                                    </span>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($post['tanggal'])->translatedFormat('d F Y') }}
                                    </small>
                                    <small class="text-muted">·</small>
                                    <small class="text-muted">
                                        ⏱ {{ $post['menit'] }} menit baca
                                    </small>
                                </div>

                                {{-- Judul --}}
                                <h5 class="fw-bold mb-2">{{ $post['judul'] }}</h5>

                                {{-- Ringkasan --}}
                                <p class="text-muted mb-3">{{ $post['ringkasan'] }}</p>

                                {{-- Footer Kartu --}}
                                <div class="d-flex align-items-center justify-content-between">
                                    <small class="text-muted">
                                        ✍️ {{ $post['penulis'] }}
                                    </small>
                                    <button class="btn btn-outline-danger btn-sm" disabled>
                                        Baca Selengkapnya →
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Kolom Kanan: Sidebar --}}
        <div class="col-md-4">

            {{-- Kategori --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header fw-bold bg-transparent border-0 pt-4 pb-0 px-4">
                    🏷️ Kategori
                </div>
                <div class="card-body px-4 pb-4">
                    @foreach ($kategori as $kat)
                        <a href="#" class="btn btn-outline-secondary btn-sm me-1 mb-1">
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Statistik --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header fw-bold bg-transparent border-0 pt-4 pb-0 px-4">
                    📊 Statistik Blog
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between border-0 px-4">
                        <span class="text-muted">Total Artikel</span>
                        <strong>{{ count($artikel) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between border-0 px-4">
                        <span class="text-muted">Penulis</span>
                        <strong>3</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between border-0 px-4 pb-4">
                        <span class="text-muted">Kategori</span>
                        <strong>{{ count($kategori) - 1 }}</strong>
                    </li>
                </ul>
            </div>

        </div>
    </div>

@endsection