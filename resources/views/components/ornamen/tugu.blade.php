@props([
    'class' => 'w-36 sm:w-48 md:w-56 h-auto',
])

<img src="{{ asset('img/ornamen/tugu.png') }}"
     alt=""
     aria-hidden="true"
     {{ $attributes->merge(['class' => "{$class} object-contain mix-blend-screen pointer-events-none select-none"]) }} />
