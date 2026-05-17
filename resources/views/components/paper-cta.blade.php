@props([
    'href'  => null,
    'type'  => 'button',
    'color' => 'tomato',
])

@php
    $palette = match($color) {
        'wine'    => 'bg-wine text-cream',
        'mustard' => 'bg-mustard text-ink',
        'sage'    => 'bg-sage text-cream',
        'cocoa'   => 'bg-cocoa text-cream',
        default   => 'bg-tomato text-cream',
    };
    $base = "inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full shadow-paper-sm transition-all duration-200 ease-bounce-soft hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none active:translate-x-[3px] active:translate-y-[3px] $palette";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</button>
@endif
