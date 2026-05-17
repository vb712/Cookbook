@props([
    'color' => 'sage',
    'icon'  => null,
    'draggable' => false,
])

@php
    $palette = match($color) {
        'mustard' => 'bg-mustard text-ink border-cocoa',
        'tomato'  => 'bg-tomato text-cream border-wine',
        'rose'    => 'bg-rose text-ink border-cocoa',
        'cream'   => 'bg-cream text-ink border-ink',
        default   => 'bg-sage text-cream border-olive',
    };
@endphp

<span {{ $attributes->merge([
        'class' => "inline-flex items-center gap-2 px-3 py-1.5 rounded-full border-2 font-sans text-sm font-medium select-none transition-transform hover:rotate-[-2deg] $palette",
        'draggable' => $draggable ? 'true' : 'false',
   ]) }}>
    @if($icon)
        <img src="{{ $icon }}" alt="" class="w-4 h-4" aria-hidden="true">
    @endif
    {{ $slot }}
</span>
