@props([
    'class' => 'w-full max-w-xs h-auto mx-auto my-6',
])

<div class="flex items-center justify-center">
    <img src="{{ asset('img/ornamen/pembatas.svg') }}"
         alt="Pembatas Ornamen"
         {{ $attributes->merge(['class' => $class]) }}
         aria-hidden="true" />
</div>
