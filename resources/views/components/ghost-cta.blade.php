@props([
    'href' => null,
    'type' => 'button',
])

@php
    $base = "inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full border-2 border-ink text-ink bg-transparent transition-colors duration-200 hover:bg-mustard hover:border-cocoa";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</button>
@endif
