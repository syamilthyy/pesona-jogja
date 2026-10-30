@props([
    'class' => 'w-auto max-w-full',
    'cermin' => false,
])

<img src="{{ asset('img/ornamen/wayang.png') }}"
     alt=""
     aria-hidden="true"
     {{ $attributes->merge(['class' => "object-contain mix-blend-screen pointer-events-none select-none " . ($cermin ? 'scale-x-[-1] ' : '') . $class]) }} />
