{{--
    Komponen: <x-button>
    Props:
        - variant  : string — primary | secondary | danger | success |
                              warning | info | outline-primary | outline-danger, dst.
                              (default: primary)
        - size     : string — sm | md | lg (default: md)
        - href     : string — jika diisi, render sebagai <a> (default: null)
        - disabled : bool   — nonaktifkan tombol (default: false)
        - full     : bool   — lebar penuh w-100 (default: false)
--}}

@props([
    'variant'  => 'primary',
    'size'     => 'md',
    'href'     => null,
    'disabled' => false,
    'full'     => false,
])

@php
    $sizeClass = match($size) {
        'sm'  => 'btn-sm',
        'lg'  => 'btn-lg',
        default => '',
    };

    $classes = "btn btn-{$variant} {$sizeClass} " . ($full ? 'w-100' : '') . ($disabled ? ' disabled' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $classes }}"
        {{ $disabled ? 'aria-disabled=true' : '' }}>
        {{ $slot }}
    </a>
@else
    <button class="{{ $classes }}" {{ $disabled ? 'disabled' : '' }}>
        {{ $slot }}
    </button>
@endif