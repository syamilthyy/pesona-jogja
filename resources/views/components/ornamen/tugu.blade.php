@props([
    'class' => 'w-auto max-w-full',
])

<img src="{{ asset('img/ornamen/tugu.png') }}"
     alt=""
     aria-hidden="true"
     {{ $attributes->merge(['class' => "object-contain mix-blend-screen pointer-events-none select-none {$class}"]) }} />
