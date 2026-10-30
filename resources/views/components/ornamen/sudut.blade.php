@props([
    'position' => 'top-left', // top-left, top-right, bottom-left, bottom-right
    'size' => 'w-4 h-4',
])

@php
    $rotations = [
        'top-left' => '',
        'top-right' => 'rotate-90',
        'bottom-right' => 'rotate-180',
        'bottom-left' => '-rotate-90',
    ];
    $rotationClass = $rotations[$position] ?? '';
@endphp

<img src="{{ asset('img/ornamen/sudut.svg') }}"
     alt="Aksen Sudut"
     {{ $attributes->merge(['class' => "{$size} {$rotationClass} pointer-events-none transition-opacity duration-200"]) }}
     aria-hidden="true" />
