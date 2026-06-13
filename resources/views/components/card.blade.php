{{--
    Komponen: <x-card>
    Slots:
        - title  : judul kartu (opsional)
        - footer : footer kartu (opsional)
        - default: isi/body kartu
    Props:
        - shadow  : bool   — tampilkan shadow (default: true)
        - border  : string — warna border Bootstrap, mis. "danger" (default: null)
--}}

@props([
    'shadow' => true,
    'border' => null,
])

<div class="card {{ $shadow ? 'shadow-sm' : '' }} {{ $border ? 'border-' . $border : 'border-0' }}">

    @if (isset($title))
        <div class="card-header fw-bold bg-transparent
            {{ $border ? 'border-' . $border : '' }}">
            {{ $title }}
        </div>
    @endif

    <div class="card-body p-4">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="card-footer bg-transparent text-muted">
            {{ $footer }}
        </div>
    @endif

</div>