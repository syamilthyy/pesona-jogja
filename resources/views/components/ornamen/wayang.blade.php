@props([
    'class' => 'w-24 sm:w-32 md:w-40 h-auto',
    'cermin' => false,
])

<img src="{{ asset('img/ornamen/wayang.png') }}"
     alt=""
     aria-hidden="true"
     {{ $attributes->merge(['class' => "{$class} object-contain mix-blend-screen pointer-events-none select-none " . ($cermin ? 'scale-x-[-1]' : '')]) }} />
