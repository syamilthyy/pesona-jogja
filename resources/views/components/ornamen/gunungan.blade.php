@props([
    'class' => 'w-16 h-auto text-emas',
])

<img src="{{ asset('img/ornamen/gunungan.svg') }}"
     alt="Ornamen Gunungan"
     {{ $attributes->merge(['class' => $class]) }}
     aria-hidden="true" />
