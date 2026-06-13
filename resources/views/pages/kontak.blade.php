@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

    {{-- Judul Halaman --}}
    <div class="mb-5">
        <h1 class="display-6 fw-bold">Hubungi Kami</h1>
        <p class="text-muted fs-5">Ada pertanyaan? Kami siap membantu.</p>
        <hr>
    </div>

    <div class="row g-5">

        {{-- Kolom Kiri: Form Kontak --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4">Kirim Pesan</h4>

                    {{-- Catatan: form ini hanya tampilan, belum berfungsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control" placeholder="email@contoh.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subjek</label>
                        <select class="form-select">
                            <option value="">-- Pilih Subjek --</option>
                            <option>Pertanyaan Materi</option>
                            <option>Laporan Bug</option>
                            <option>Saran & Masukan</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Pesan</label>
                        <textarea class="form-control" rows="5"
                            placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>

                    <div class="alert alert-warning py-2 mb-4">
                        <small>⚠️ Form ini hanya tampilan dan belum berfungsi. Akan diimplementasikan di bab selanjutnya.</small>
                    </div>

                    <button class="btn btn-danger w-100 py-2 fw-bold" disabled>
                        Kirim Pesan
                    </button>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Info Kontak --}}
        <div class="col-md-5">

            <h4 class="fw-bold mb-4">Informasi Kontak</h4>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3 flex-shrink-0">
                    <span class="fs-5">📧</span>
                </div>
                <div>
                    <div class="fw-semibold">Email</div>
                    <div class="text-muted">admin@laravel.test</div>
                </div>
            </div>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3 flex-shrink-0">
                    <span class="fs-5">📞</span>
                </div>
                <div>
                    <div class="fw-semibold">Telepon</div>
                    <div class="text-muted">0812-3456-7890</div>
                </div>
            </div>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3 flex-shrink-0">
                    <span class="fs-5">📍</span>
                </div>
                <div>
                    <div class="fw-semibold">Alamat</div>
                    <div class="text-muted">Bandung, Jawa Barat, Indonesia</div>
                </div>
            </div>

            <div class="d-flex align-items-start">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3 flex-shrink-0">
                    <span class="fs-5">🕐</span>
                </div>
                <div>
                    <div class="fw-semibold">Jam Operasional</div>
                    <div class="text-muted">Senin – Jumat, 08.00 – 17.00 WIB</div>
                </div>
            </div>

        </div>
    </div>

@endsection