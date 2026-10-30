@props([
    'opacity' => 'opacity-5',
])

<div {{ $attributes->merge(['class' => "absolute inset-0 pointer-events-none {$opacity} bg-repeat bg-center z-0"]) }}
     style="background-image: url('{{ asset('img/ornamen/kawung.svg') }}'); background-size: 80px 80px;"
     aria-hidden="true">
</div>
