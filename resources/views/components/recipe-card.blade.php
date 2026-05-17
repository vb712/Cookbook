@props([
    'recipe' => null,
    'tilt'   => '0',
    'href'   => null,
])

@php
    $title       = $recipe?->title       ?? ($slot->isEmpty() ? 'Untitled Recipe' : null);
    $image       = $recipe?->image       ?? '/img/recipes/pasta-1.jpg';
    $cookTime    = $recipe?->cook_time   ?? null;
    $calories    = $recipe?->calories    ?? null;
    $cuisine     = $recipe?->cuisine     ?? null;
    $description = $recipe?->description ?? null;
    $url         = $href ?? ($recipe ? url('/recipes/'.$recipe->slug) : '#');
@endphp

<article {{ $attributes->merge(['class' => 'group relative bg-ivory border-[1.5px] border-ink rounded-2xl shadow-paper hover:shadow-paper-lg hover:-translate-x-[2px] hover:-translate-y-[2px] transition-all duration-200 ease-bounce-soft overflow-hidden block']) }}
         style="transform: rotate({{ $tilt }}deg);">

    <a href="{{ $url }}" class="block">
        <div class="relative aspect-[4/3] overflow-hidden bg-cream">
            <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover">

            @if($cuisine)
                <span class="absolute top-3 left-3 inline-block px-2.5 py-1 rounded-md border-2 border-wine font-chip text-[10px] font-bold uppercase tracking-[0.08em] bg-tomato text-cream"
                      style="transform: rotate(-3deg);">{{ $cuisine }}</span>
            @endif

            @if($cookTime)
                <span class="absolute top-3 right-3 inline-block px-2.5 py-1 rounded-md border-2 border-cocoa font-chip text-[10px] font-bold uppercase tracking-[0.08em] bg-mustard text-ink"
                      style="transform: rotate(3deg);">{{ $cookTime }} min</span>
            @endif
        </div>

        <div class="p-4 sm:p-5">
            <h3 class="font-display font-bold text-xl sm:text-2xl leading-tight text-ink line-clamp-2">
                {{ $title ?? $slot }}
            </h3>

            @if($description)
                <p class="font-doodle text-lg text-espresso/80 mt-1 line-clamp-1">{{ $description }}</p>
            @endif

            <div class="flex items-center justify-between mt-3 text-xs">
                @if($calories)
                    <span class="inline-flex items-center gap-1 text-espresso">
                        <img src="/img/icons/doodle/flame.svg" alt="" class="w-4 h-4" aria-hidden="true">
                        {{ $calories }} cal
                    </span>
                @else
                    <span></span>
                @endif

                <img src="/img/icons/doodle/heart.svg" alt="" class="w-5 h-5 opacity-60 group-hover:opacity-100" aria-hidden="true">
            </div>
        </div>
    </a>
</article>
