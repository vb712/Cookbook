<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Explore recipes · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav active="explore" />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto">

            {{-- Heading --}}
            <div class="text-center mb-8">
                <p class="font-doodle text-3xl text-tomato">discover what's cooking</p>
                <h1 class="font-display font-black text-6xl sm:text-7xl text-wine tracking-tight">EXPLORE RECIPES</h1>
                <div class="flex justify-center mt-3"><x-squiggle-underline width="w-60" /></div>
            </div>

            {{-- Search + filters bar --}}
            <form method="GET" action="{{ url('/explore') }}" class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-5 mb-10">
                <div class="flex gap-3 items-center">
                    <img src="/img/icons/doodle/search.svg" alt="" class="w-7 h-7" aria-hidden="true">
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}"
                           placeholder="what are you craving?"
                           class="flex-1 bg-cream border-2 border-ink rounded-full px-5 py-3 font-doodle text-2xl text-ink placeholder:text-espresso/40 focus:border-tomato focus:outline-none">
                    <button type="submit" class="font-display font-bold uppercase tracking-wide bg-tomato text-cream px-6 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                        Search
                    </button>
                </div>

                <div class="mt-4 space-y-3">
                    <div>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60 mb-2">Cuisine</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ url('/explore') }}{{ request()->only(['q','meal_type']) ? '?'.http_build_query(request()->only(['q','meal_type'])) : '' }}">
                                <x-sticker-label color="{{ empty($filters['cuisine']) ? 'wine' : 'cream' }}">All</x-sticker-label>
                            </a>
                            @foreach($cuisines as $c)
                                <a href="{{ url('/explore?'.http_build_query(array_merge(request()->only(['q','meal_type']), ['cuisine' => $c]))) }}">
                                    <x-sticker-label color="{{ ($filters['cuisine'] ?? null) === $c ? 'wine' : 'cream' }}">{{ $c }}</x-sticker-label>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60 mb-2">Meal type</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ url('/explore') }}{{ request()->only(['q','cuisine']) ? '?'.http_build_query(request()->only(['q','cuisine'])) : '' }}">
                                <x-sticker-label color="{{ empty($filters['meal_type']) ? 'sage' : 'cream' }}">All</x-sticker-label>
                            </a>
                            @foreach($mealTypes as $mt)
                                <a href="{{ url('/explore?'.http_build_query(array_merge(request()->only(['q','cuisine']), ['meal_type' => $mt]))) }}">
                                    <x-sticker-label color="{{ ($filters['meal_type'] ?? null) === $mt ? 'sage' : 'cream' }}">{{ $mt }}</x-sticker-label>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>

            {{-- Results --}}
            @if($recipes->isEmpty())
                <div class="text-center py-20">
                    <img src="/img/icons/doodle/empty-plate.svg" alt="" class="w-32 h-32 mx-auto opacity-60" aria-hidden="true">
                    <p class="font-doodle text-3xl text-espresso/70 mt-4">no recipes match — try a different ingredient</p>
                    <a href="{{ url('/explore') }}" class="font-chip uppercase text-sm tracking-wider text-tomato underline mt-4 inline-block">Clear filters</a>
                </div>
            @else
                <p class="font-doodle text-xl text-espresso/70 mb-4">{{ $recipes->total() }} recipes found</p>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($recipes as $i => $recipe)
                        <x-recipe-card :recipe="$recipe" :tilt="['-2','0','2','1','-1','0'][$i % 6]" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $recipes->links() }}
                </div>
            @endif
        </div>
    </main>

    <footer class="bg-cocoa text-cream py-8 px-6 mt-12 -mb-px">
        <p class="text-xs text-cream/60 max-w-3xl mx-auto text-center">
            Food emoji by <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a> · CC BY-SA 4.0 ·
            Recipe data from <a href="https://themealdb.com" class="underline hover:text-mustard">TheMealDB</a>
        </p>
    </footer>
</body>
</html>
