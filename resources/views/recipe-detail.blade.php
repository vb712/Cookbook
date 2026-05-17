<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $recipe->title }} · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav active="explore" />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-5xl mx-auto">

            {{-- Polaroid hero --}}
            <div class="relative max-w-3xl mx-auto bg-ivory border-2 border-ink rounded-2xl shadow-paper-lg p-4 sm:p-6"
                 style="transform: rotate(-2deg);">

                {{-- Tape corners --}}
                <img src="/img/doodles/squiggles/tape.svg" alt=""
                     class="absolute -top-3 left-6 w-20 rotate-[-20deg] pointer-events-none" aria-hidden="true">
                <img src="/img/doodles/squiggles/tape.svg" alt=""
                     class="absolute -top-3 right-6 w-20 rotate-[15deg] pointer-events-none" aria-hidden="true">

                <div class="relative aspect-[16/10] overflow-hidden rounded-xl border-2 border-ink/30">
                    @if($recipe->image)
                        <img src="{{ $recipe->image }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-mustard to-tomato flex items-center justify-center">
                            <img src="/img/icons/doodle/pot.svg" alt="" class="w-20 h-20 invert opacity-60" aria-hidden="true">
                        </div>
                    @endif

                    {{-- Sticker overlays --}}
                    <span class="absolute top-3 left-3 inline-block px-3 py-1.5 rounded-md border-2 border-wine font-chip text-xs font-bold uppercase tracking-[0.08em] bg-tomato text-cream"
                          style="transform: rotate(-4deg);">{{ $recipe->cuisine }}</span>
                    <span class="absolute top-3 right-3 inline-block px-3 py-1.5 rounded-md border-2 border-cocoa font-chip text-xs font-bold uppercase tracking-[0.08em] bg-mustard text-ink"
                          style="transform: rotate(3deg);">{{ $recipe->cook_time }} min</span>
                    <span class="absolute bottom-3 right-3 inline-block px-3 py-1.5 rounded-md border-2 border-olive font-chip text-xs font-bold uppercase tracking-[0.08em] bg-sage text-cream"
                          style="transform: rotate(-2deg);">{{ $recipe->calories }} cal</span>
                </div>

                <div class="text-center mt-5 px-2">
                    <p class="font-doodle text-2xl text-tomato">{{ strtolower($recipe->meal_type) }}</p>
                    <h1 class="font-display font-black text-4xl sm:text-5xl text-wine leading-tight">{{ $recipe->title }}</h1>
                    @if($recipe->description)
                        <p class="font-sans text-espresso/80 mt-2 max-w-xl mx-auto">{{ $recipe->description }}</p>
                    @endif
                </div>
            </div>

            {{-- Quick stats --}}
            <div class="grid grid-cols-4 gap-3 mt-12 max-w-3xl mx-auto">
                @foreach([
                    ['Cal',     $recipe->calories, 'flame'],
                    ['Protein', $recipe->protein.'g', 'dumbbell'],
                    ['Carbs',   $recipe->carbs.'g', 'leaf'],
                    ['Fat',     $recipe->fat.'g',   'chili'],
                ] as [$label, $value, $icon])
                    <div class="bg-ivory border-2 border-ink rounded-xl shadow-paper-sm p-3 text-center">
                        <img src="/img/icons/doodle/{{ $icon }}.svg" alt="" class="w-7 h-7 mx-auto opacity-80" aria-hidden="true">
                        <p class="font-display font-bold text-xl text-wine mt-1">{{ $value }}</p>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Two-column body --}}
            <div class="grid lg:grid-cols-12 gap-10 mt-16 max-w-5xl mx-auto">

                {{-- Ingredients (left, sticky) --}}
                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28 bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <img src="/img/icons/doodle/leaf.svg" alt="" class="w-7 h-7" aria-hidden="true">
                            <h2 class="font-display font-bold text-2xl">Ingredients</h2>
                        </div>

                        <ul x-data="{ checked: {} }" class="space-y-2">
                            @foreach($recipe->ingredients as $ing)
                                <li class="flex items-center gap-3">
                                    <button type="button"
                                            @click="checked[{{ $ing->id }}] = !checked[{{ $ing->id }}]"
                                            class="shrink-0 w-7 h-7 rounded-md border-2 border-ink flex items-center justify-center bg-cream"
                                            aria-label="Toggle {{ $ing->name }}">
                                        <img src="/img/icons/doodle/check.svg" alt="" class="w-5 h-5"
                                             x-show="checked[{{ $ing->id }}]" x-cloak>
                                    </button>
                                    <div class="flex-1 flex justify-between items-baseline gap-3"
                                         :class="checked[{{ $ing->id }}] ? 'opacity-40 line-through' : ''">
                                        <span class="font-sans capitalize">{{ $ing->name }}</span>
                                        <span class="font-chip text-xs uppercase tracking-wider text-espresso/60 shrink-0">{{ $ing->pivot->quantity ?? '' }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        @auth
                            <form method="POST" action="{{ url('/recipes/'.$recipe->slug.'/favorite') }}" class="mt-6">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 font-display font-bold uppercase tracking-wide text-sm py-3 rounded-full shadow-paper-sm transition-all hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none {{ $isFavorited ? 'bg-tomato text-cream' : 'bg-cream text-ink border-2 border-ink' }}">
                                    <img src="/img/icons/doodle/heart.svg" alt="" class="w-5 h-5 {{ $isFavorited ? 'invert' : '' }}" aria-hidden="true">
                                    {{ $isFavorited ? 'Favorited' : 'Save to favorites' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block mt-6 text-center font-doodle text-lg text-espresso/70 hover:text-tomato">
                                log in to save recipes ↗
                            </a>
                        @endauth
                    </div>
                </aside>

                {{-- Instructions (right) --}}
                <section class="lg:col-span-7">
                    <div class="flex items-center gap-2 mb-6">
                        <img src="/img/icons/doodle/pot.svg" alt="" class="w-7 h-7" aria-hidden="true">
                        <h2 class="font-display font-bold text-2xl">How to cook</h2>
                    </div>

                    <ol class="space-y-5">
                        @foreach($recipe->instructions as $i => $step)
                            <li class="bg-ivory border-2 border-ink rounded-2xl shadow-paper-sm p-5 flex gap-4"
                                style="transform: rotate({{ $i % 2 ? '-0.5' : '0.5' }}deg);">
                                <span class="font-display font-black text-4xl text-tomato leading-none shrink-0">{{ $i + 1 }}</span>
                                <p class="text-base leading-relaxed pt-1">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>

            {{-- Similar recipes --}}
            @if($similar->isNotEmpty())
                <section class="mt-20">
                    <div class="text-center mb-10">
                        <p class="font-doodle text-2xl text-tomato">if you liked this</p>
                        <h2 class="font-display font-black text-4xl text-wine">YOU MIGHT ALSO LIKE</h2>
                        <div class="flex justify-center mt-3"><x-squiggle-underline color="sage" /></div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-6">
                        @foreach($similar as $i => $s)
                            <x-recipe-card :recipe="$s" :tilt="['-1','0','1'][$i] ?? '0'" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <footer class="bg-cocoa text-cream py-8 px-6 mt-12 -mb-px">
        <p class="text-xs text-cream/60 max-w-3xl mx-auto text-center">
            Recipe data from <a href="https://themealdb.com" class="underline hover:text-mustard">TheMealDB</a> ·
            Food emoji by <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a> · CC BY-SA 4.0
        </p>
    </footer>
</body>
</html>
