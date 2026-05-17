@props([
    'color' => 'mustard',
    'width' => 'w-40',
])

@php
    $textColor = match($color) {
        'tomato' => 'text-tomato',
        'sage'   => 'text-sage',
        'wine'   => 'text-wine',
        'ink'    => 'text-ink',
        default  => 'text-mustard',
    };
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 24" fill="none"
     {{ $attributes->merge(['class' => "$width h-3 block $textColor"]) }}
     aria-hidden="true"
     x-data="{ drawn: false }"
     x-init="
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { drawn = true; io.disconnect(); } });
        }, { rootMargin: '-50px' });
        io.observe($el);
     ">
    <path d="M4 14 C 30 6, 60 22, 90 14 S 150 6, 180 14 S 240 22, 270 14 S 312 6, 316 14"
          stroke="currentColor" stroke-width="5" stroke-linecap="round"
          stroke-dasharray="400"
          :stroke-dashoffset="drawn ? 0 : 400"
          style="transition: stroke-dashoffset 1.2s ease-out;" />
</svg>
