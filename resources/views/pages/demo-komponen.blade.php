@extends('layouts.app')

@section('title', 'Demo Komponen')

@section('content')

    <x-breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Demo Komponen'],
    ]" />

    <div class="mb-5">
        <h1 class="display-6 fw-bold">Demo Blade Components</h1>
        <p class="text-muted fs-5">Halaman ini menampilkan semua komponen yang telah dibuat.</p>
        <hr>
    </div>

    {{-- Demo: x-alert --}}
    <x-card class="mb-4" border="danger">
        <x-slot:title>🔔 Komponen: &lt;x-alert&gt;</x-slot:title>

        <x-alert type="success" message="Data berhasil disimpan ke database." />
        <x-alert type="danger"  message="Terjadi kesalahan. Silakan coba lagi." />
        <x-alert type="warning" message="Perhatian! Sesi Anda akan segera berakhir." />
        <x-alert type="info"    message="Laravel 13 telah dirilis dengan fitur-fitur baru." />

        <x-slot:footer>
            Penggunaan: <code>&lt;x-alert type="success" message="Pesan Anda" /&gt;</code>
        </x-slot:footer>
    </x-card>

    {{-- Demo: x-badge --}}
    <x-card class="mb-4" border="danger">
        <x-slot:title>🏷️ Komponen: &lt;x-badge&gt;</x-slot:title>

        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <x-badge color="primary">Primary</x-badge>
            <x-badge color="secondary">Secondary</x-badge>
            <x-badge color="success">Success</x-badge>
            <x-badge color="danger">Danger</x-badge>
            <x-badge color="warning">Warning</x-badge>
            <x-badge color="info">Info</x-badge>
            <x-badge color="dark">Dark</x-badge>
        </div>

        <p class="text-muted mb-2">Versi Outline:</p>
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <x-badge color="primary" :outline="true">Primary</x-badge>
            <x-badge color="danger"  :outline="true">Danger</x-badge>
            <x-badge color="success" :outline="true">Success</x-badge>
        </div>

        <p class="text-muted mb-2">Versi Pill:</p>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <x-badge color="primary" :pill="true">Tutorial</x-badge>
            <x-badge color="danger"  :pill="true">Laravel</x-badge>
            <x-badge color="success" :pill="true">PHP</x-badge>
        </div>

        <x-slot:footer>
            Penggunaan: <code>&lt;x-badge color="success" :pill="true"&gt;Teks&lt;/x-badge&gt;</code>
        </x-slot:footer>
    </x-card>

    {{-- Demo: x-button --}}
    <x-card class="mb-4" border="danger">
        <x-slot:title>🔘 Komponen: &lt;x-button&gt;</x-slot:title>

        <p class="text-muted mb-2">Variant:</p>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <x-button variant="primary">Primary</x-button>
            <x-button variant="secondary">Secondary</x-button>
            <x-button variant="danger">Danger</x-button>
            <x-button variant="success">Success</x-button>
            <x-button variant="outline-primary">Outline Primary</x-button>
            <x-button variant="outline-danger">Outline Danger</x-button>
        </div>

        <p class="text-muted mb-2">Ukuran:</p>
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <x-button size="sm">Kecil</x-button>
            <x-button>Normal</x-button>
            <x-button size="lg">Besar</x-button>
        </div>

        <p class="text-muted mb-2">Sebagai Link & Disabled:</p>
        <div class="d-flex flex-wrap gap-2">
            <x-button href="{{ route('home') }}" variant="primary">Link ke Beranda</x-button>
            <x-button :disabled="true" variant="secondary">Disabled</x-button>
        </div>

        <x-slot:footer>
            Penggunaan: <code>&lt;x-button variant="primary" size="lg"&gt;Klik&lt;/x-button&gt;</code>
        </x-slot:footer>
    </x-card>

    {{-- Demo: x-breadcrumb --}}
    <x-card class="mb-4" border="danger">
        <x-slot:title>🧭 Komponen: &lt;x-breadcrumb&gt;</x-slot:title>

        <x-breadcrumb :items="[
            ['label' => 'Beranda',    'url' => route('home')],
            ['label' => 'Blog',       'url' => route('blog')],
            ['label' => 'Artikel Ini'],
        ]" />

        <x-slot:footer>
            Penggunaan: <code>&lt;x-breadcrumb :items="[['label' => 'Home', 'url' => '/'], ['label' => 'Halaman Ini']]" /&gt;</code>
        </x-slot:footer>
    </x-card>

    {{-- Demo: x-card --}}
    <x-card border="danger">
        <x-slot:title>🃏 Komponen: &lt;x-card&gt;</x-slot:title>

        <div class="row g-3">
            <div class="col-md-4">
                <x-card :shadow="true">
                    <x-slot:title>Kartu dengan Judul</x-slot:title>
                    Ini adalah isi body kartu.
                    <x-slot:footer>Footer kartu di sini.</x-slot:footer>
                </x-card>
            </div>
            <div class="col-md-4">
                <x-card border="success">
                    <x-slot:title>Kartu dengan Border</x-slot:title>
                    Border warna success dari Bootstrap.
                </x-card>
            </div>
            <div class="col-md-4">
                <x-card :shadow="false">
                    Kartu tanpa shadow dan tanpa judul.
                </x-card>
            </div>
        </div>

        <x-slot:footer>
            Penggunaan: <code>&lt;x-card border="danger"&gt;&lt;x-slot:title&gt;Judul&lt;/x-slot:title&gt;Isi&lt;/x-card&gt;</code>
        </x-slot:footer>
    </x-card>

@endsection