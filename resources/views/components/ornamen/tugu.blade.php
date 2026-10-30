@props([
    'class' => 'h-[260px] sm:h-[320px] md:h-[380px] lg:h-[430px] w-auto max-w-full',
])

<img src="{{ asset('img/ornamen/tugu.png') }}"
     alt=""
     aria-hidden="true"
     {{ $attributes->merge(['class' => "{$class} object-contain mix-blend-screen pointer-events-none select-none"]) }} />
