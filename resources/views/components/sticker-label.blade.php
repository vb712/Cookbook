@props([
    'color' => 'mustard',
    'tilt'  => '-2',
    'as'    => 'span',
])

@php
    $palette = match($color) {
        'sage'    => 'bg-sage text-cream border-olive',
        'tomato'  => 'bg-tomato text-cream border-wine',
        'wine'    => 'bg-wine text-cream border-cocoa',
        'cream'   => 'bg-cream text-ink border-ink',
        'rose'    => 'bg-rose text-ink border-cocoa',
        'cocoa'   => 'bg-cocoa text-cream border-ink',
        default   => 'bg-mustard text-ink border-cocoa',
    };
    $tag = $as;
@endphp

<{{ $tag }} {{ $attributes->merge([
        'class' => "inline-block px-3.5 py-2 rounded-lg border-2 font-chip text-xs sm:text-sm font-bold uppercase tracking-[0.08em] transition-transform duration-200 hover:rotate-0 select-none $palette",
        'style' => 'transform: rotate(' . $tilt . 'deg);',
   ]) }}>
    {{ $slot }}
</{{ $tag }}>
