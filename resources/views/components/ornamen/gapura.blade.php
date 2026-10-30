@props([
    'class' => 'w-32 h-auto text-emas',
])

<img src="{{ asset('img/ornamen/gapura.svg') }}"
     alt="Ornamen Gapura"
     {{ $attributes->merge(['class' => $class]) }}
     aria-hidden="true" />
