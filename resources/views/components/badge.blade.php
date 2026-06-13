{{--
    Komponen: <x-badge>
    Props:
        - color   : string — warna Bootstrap: primary | secondary | success |
                             danger | warning | info | dark | light (default: secondary)
        - outline : bool   — tampilkan versi outline (default: false)
        - pill    : bool   — tampilkan bentuk pill/rounded-pill (default: false)
--}}

@props([
    'color'   => 'secondary',
    'outline' => false,
    'pill'    => false,
])

<span class="badge
    {{ $outline ? 'bg-' . $color . ' bg-opacity-10 text-' . $color . ' border border-' . $color : 'bg-' . $color }}
    {{ $pill ? 'rounded-pill' : '' }}">
    {{ $slot }}
</span>