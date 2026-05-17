@props([
    'from'    => 'wine',
    'to'      => 'cream',
    'variant' => 2,
])

@php
    $path = "/img/dividers/wave-{$from}-to-{$to}-{$variant}.svg";
@endphp

<div {{ $attributes->merge(['class' => 'w-full leading-none -mb-px']) }}>
    <img src="{{ $path }}" alt="" aria-hidden="true" class="block w-full h-auto select-none">
</div>
