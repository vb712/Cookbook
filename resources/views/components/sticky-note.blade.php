@props([
    'color' => 'mustard',
    'tilt'  => '3',
])

@php
    $palette = match($color) {
        'rose'    => 'bg-rose text-ink',
        'sage'    => 'bg-sage text-cream',
        'cream'   => 'bg-cream text-ink',
        default   => 'bg-mustard text-ink',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative inline-block max-w-sm p-5 pt-7 rounded-md border-2 border-ink shadow-paper $palette"]) }}
     style="transform: rotate({{ $tilt }}deg);">
    <img src="/img/doodles/squiggles/tape.svg" alt="" aria-hidden="true"
         class="absolute -top-3 left-1/2 -translate-x-1/2 w-20 h-auto pointer-events-none">
    <div class="font-doodle text-xl leading-snug">
        {{ $slot }}
    </div>
</div>
