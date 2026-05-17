@props([
    'compact' => false,
])

@php
    $builders = [
        ['name' => 'Vansh Budhiraja',      'url' => 'https://www.linkedin.com/in/vansh-budhiraja/'],
        ['name' => 'Sumehar Singh Grewal', 'url' => 'https://www.linkedin.com/in/sumeharsinghgrewal/'],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'text-xs text-cream/60 max-w-3xl mx-auto text-center leading-relaxed space-y-2']) }}>
    <p>
        Food emoji by
        <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a>
        — <a href="https://creativecommons.org/licenses/by-sa/4.0/" class="underline hover:text-mustard">CC BY-SA 4.0</a>.
        Recipe data from
        <a href="https://themealdb.com" class="underline hover:text-mustard">TheMealDB</a>.
    </p>

    <p class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 pt-1">
        <span class="font-doodle text-base text-cream/70">cooked up by</span>
        @foreach($builders as $i => $b)
            <a href="{{ $b['url'] }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 hover:text-mustard transition-colors group">
                <svg viewBox="0 0 24 24" class="w-4 h-4 fill-current opacity-80 group-hover:opacity-100" aria-hidden="true">
                    <path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.66H9.36V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.23 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.72V1.72C24 .77 23.21 0 22.23 0z"/>
                </svg>
                <span class="font-medium underline-offset-2 hover:underline">{{ $b['name'] }}</span>
            </a>
            @if($i === 0)
                <span class="text-cream/40">·</span>
            @endif
        @endforeach
    </p>
</div>
