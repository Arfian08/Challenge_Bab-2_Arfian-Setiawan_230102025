{{--
    Komponen: <x-alert>
    Props:
        - type    : string — success | danger | warning | info (default: info)
        - message : string — pesan yang ditampilkan
        - dismissible : bool — apakah bisa ditutup (default: true)
--}}

@props([
    'type'        => 'info',
    'message'     => '',
    'dismissible' => true,
])

@php
    $icons = [
        'success' => '✅',
        'danger'  => '❌',
        'warning' => '⚠️',
        'info'    => '💡',
    ];
    $icon = $icons[$type] ?? '💡';
@endphp

<div class="alert alert-{{ $type }} {{ $dismissible ? 'alert-dismissible' : '' }} fade show d-flex align-items-start gap-2"
    role="alert">
    <span class="flex-shrink-0">{{ $icon }}</span>
    <div>
        {{ $message ?: $slot }}
    </div>
    @if ($dismissible)
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    @endif
</div>