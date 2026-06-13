{{--
    Komponen: <x-breadcrumb>
    Props:
        - items : array — daftar item breadcrumb
                          Format: [['label' => 'Beranda', 'url' => '/'], ['label' => 'Blog']]
                          Item terakhir dianggap aktif (tanpa url).
--}}

@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            @foreach ($items as $index => $item)
                @if ($loop->last)
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $item['label'] }}
                    </li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $item['url'] ?? '#' }}" class="text-decoration-none text-danger">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif