<!DOCTYPE html>
<html lang="id" data-bs-theme="light" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Laravel') | Belajar Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    {{-- Terapkan tema secepat mungkin agar tidak ada flash putih --}}
    <script>
        (function () {
            const tema = localStorage.getItem('tema') || 'light';
            document.documentElement.setAttribute('data-bs-theme', tema);
        })();
    </script>
</head>
<body>

    {{-- ===== NAVIGASI ===== --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                🔴 Belajar Laravel
            </a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                            href="{{ route('tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portofolio') ? 'active' : '' }}"
                            href="{{ route('portofolio') }}">Portofolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}"
                            href="{{ route('blog') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                            href="{{ route('kontak') }}">Kontak</a>
                    </li>

                    {{-- ===== TOMBOL DARK MODE ===== --}}
                    <li class="nav-item ms-2">
                        <button id="dark-mode-toggle"
                            class="btn btn-outline-light"
                            title="Ganti Tema"
                            aria-label="Toggle dark mode">
                            🌙
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- ===== KONTEN UTAMA ===== --}}
    <main class="container my-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 fw-bold">🔴 Belajar Laravel</p>
                    <small class="text-secondary">Modul Praktikum Laravel 13</small>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <p class="mb-0 text-secondary">
                        &copy; {{ date('Y') }} Dibuat dengan ❤️ menggunakan Laravel 13
                    </p>
                </div>
            </div>
        </div>
    </footer>

    {{-- ===== SCRIPT DARK MODE (via @stack) ===== --}}
    @stack('scripts')

    @push('dark-mode-script')
    <script>
        (function () {
            const htmlRoot  = document.getElementById('html-root');
            const toggleBtn = document.getElementById('dark-mode-toggle');

            // Fungsi: terapkan tema
            function terapkanTema(tema) {
                htmlRoot.setAttribute('data-bs-theme', tema);
                toggleBtn.textContent = tema === 'dark' ? '☀️' : '🌙';
                toggleBtn.title = tema === 'dark' ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap';
                localStorage.setItem('tema', tema);
            }

            // Terapkan tema tersimpan saat halaman dimuat
            const temaTersimpan = localStorage.getItem('tema') || 'light';
            terapkanTema(temaTersimpan);

            // Toggle saat tombol diklik
            toggleBtn.addEventListener('click', function () {
                const temaSekarang = htmlRoot.getAttribute('data-bs-theme');
                terapkanTema(temaSekarang === 'dark' ? 'light' : 'dark');
            });
        })();
    </script>
    @endpush

    {{-- Render stack dark-mode-script --}}
    @stack('dark-mode-script')

</body>
</html>