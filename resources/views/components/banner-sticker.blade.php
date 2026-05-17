@props([
    'outer' => 'sage',
    'inner' => 'cream',
    'tilt'  => '-1',
])

@php
    $outerBg = match($outer) {
        'wine'   => 'bg-wine',
        'tomato' => 'bg-tomato',
        'olive'  => 'bg-olive',
        'cocoa'  => 'bg-cocoa',
        default  => 'bg-sage',
    };
    $innerBg = match($inner) {
        'mustard' => 'bg-mustard text-ink',
        'sage'    => 'bg-sage text-cream',
        'ivory'   => 'bg-ivory text-ink',
        default   => 'bg-cream text-ink',
    };
@endphp

<div {{ $attributes->merge(['class' => "inline-block p-2 rounded-2xl border-2 border-ink shadow-paper $outerBg"]) }}
     style="transform: rotate({{ $tilt }}deg);">
    <div class="px-6 py-4 sm:px-10 sm:py-5 rounded-xl border-2 border-ink/30 {{ $innerBg }}">
        <p class="font-display font-bold text-xl sm:text-2xl uppercase tracking-tight text-center leading-tight">
            {{ $slot }}
        </p>
    </div>
</div>
