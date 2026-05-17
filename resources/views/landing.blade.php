<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CookBook · Cook better. Plan smarter. Eat happier.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased relative paper-grain">

    <x-floating-nav />

    {{-- HERO --}}
    <section class="relative bg-wine text-cream pt-28 lg:pt-24 pb-12 overflow-hidden">
        <div class="absolute inset-0 bg-doodles opacity-[0.05] pointer-events-none"></div>

        <div class="relative max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-6 text-center lg:text-left">
                <p class="font-doodle text-3xl text-mustard mb-2">welcome to the new way to cook</p>
                <h1 class="font-display font-black text-[14vw] sm:text-[10vw] lg:text-[5.5vw] leading-[0.9] tracking-tight">
                    COOK<br>
                    <span class="text-mustard">BETTER.</span><br>
                    PLAN<br>
                    <span class="text-burnt">SMARTER.</span><br>
                    EAT<br>
                    <span class="text-rose">HAPPIER.</span>
                </h1>

                <div class="mt-8 flex flex-wrap gap-4 justify-center lg:justify-start">
                    <x-paper-cta href="{{ url('/explore') }}">Explore recipes</x-paper-cta>
                    <a href="{{ url('/planner') }}" class="inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full border-2 border-cream text-cream bg-transparent transition-colors duration-200 hover:bg-cream hover:text-wine">
                        Generate meal plan
                    </a>
                </div>

                <div class="mt-6 flex items-center gap-2 justify-center lg:justify-start text-sm text-cream/70">
                    <img src="/img/icons/doodle/pot.svg" alt="" class="w-5 h-5 invert opacity-60" aria-hidden="true">
                    <span class="font-doodle text-xl">145 recipes ready, AI-powered ideas waiting</span>
                </div>
            </div>

            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="relative lg:-mt-12 lg:translate-x-12">
                    <img src="/img/illustrations/Gemini_Generated_Image_4tkugf4tkugf4tku.png"
                         alt="Vintage pantry illustration with flour, eggs, sugar, and herbs"
                         class="w-full max-w-md lg:max-w-none rounded-2xl border-2 border-cream/30 shadow-paper-lg"
                         style="transform: rotate(2deg);">
                    <img src="/img/doodles/squiggles/arrow-doodle.svg" alt=""
                         class="absolute -bottom-20 -left-24 w-64 invert opacity-60 hidden lg:block" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>

    <x-wave-divider from="wine" to="cream" :variant="2" />

    {{-- TAGLINE BANNER --}}
    <section class="py-16 px-6">
        <div class="flex justify-center">
            <x-banner-sticker>Cook without stress · Eat with intention</x-banner-sticker>
        </div>
    </section>

    {{-- FEATURED RECIPES --}}
    <section class="py-12 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <p class="font-doodle text-2xl text-tomato">fresh from the kitchen</p>
                <h2 class="font-display font-black text-5xl sm:text-6xl text-wine tracking-tight mt-1">FEATURED TODAY</h2>
                <div class="flex justify-center mt-3"><x-squiggle-underline width="w-48" /></div>
            </div>

            <div class="grid sm:grid-cols-3 gap-8">
                @php $tilts = ['-2', '1', '-1']; @endphp
                @foreach($featured as $i => $recipe)
                    <x-recipe-card :recipe="$recipe" :tilt="$tilts[$i] ?? '0'" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- AI MEAL PLANNER SHOWCASE --}}
    <section class="relative bg-olive text-cream py-20 px-6 mt-12">
        <div class="absolute inset-0 bg-doodles opacity-[0.06] pointer-events-none"></div>

        <div class="relative max-w-6xl mx-auto grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <p class="font-doodle text-3xl text-mustard">your AI sous-chef</p>
                <h2 class="font-display font-black text-5xl lg:text-6xl text-cream tracking-tight mt-2">
                    7-DAY PLANS<br>IN 7 SECONDS.
                </h2>
                <p class="font-sans text-lg text-cream/80 mt-4 max-w-md">
                    Tell us your dietary goals. We'll build a full week of breakfast, lunch, and dinner — auto-generated shopping list included.
                </p>
                <div class="mt-6">
                    <x-paper-cta href="{{ url('/planner') }}" color="mustard">Generate AI plan</x-paper-cta>
                </div>
            </div>

            <div class="lg:col-span-7 relative">
                <img src="/img/doodles/squiggles/arrow-doodle.svg" alt=""
                     class="absolute -top-8 -left-12 w-32 invert opacity-60 rotate-12 hidden lg:block" aria-hidden="true">

                <div class="grid grid-cols-7 gap-2">
                    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i => $day)
                        <div class="bg-cream text-ink rounded-xl border-2 border-ink p-3 shadow-paper-sm text-center"
                             style="transform: rotate({{ ($i % 2 ? -1 : 1) }}deg);">
                            <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60">{{ $day }}</p>
                            <p class="font-display font-bold text-lg leading-none mt-1">{{ $i + 1 }}</p>
                            <div class="mt-2 space-y-1">
                                <div class="h-2 bg-sage/50 rounded-full"></div>
                                <div class="h-2 bg-tomato/50 rounded-full"></div>
                                <div class="h-2 bg-mustard rounded-full"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <img src="/img/icons/doodle/calendar.svg" alt=""
                     class="absolute -bottom-12 right-0 w-20 invert opacity-50 hidden lg:block" aria-hidden="true">
            </div>
        </div>
    </section>

    <x-wave-divider from="olive" to="cream" :variant="3" />

    {{-- FEATURES BENTO --}}
    <section class="py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="font-display font-black text-5xl text-wine tracking-tight">EVERYTHING YOU NEED</h2>
                <div class="flex justify-center mt-3"><x-squiggle-underline color="tomato" width="w-56" /></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 auto-rows-[180px]">
                {{-- Large: Ingredient search --}}
                <div class="md:col-span-2 md:row-span-2 bg-wine text-cream rounded-2xl border-2 border-ink p-8 shadow-paper relative overflow-hidden flex flex-col justify-between">
                    <div>
                        <img src="/img/icons/doodle/search.svg" alt="" class="w-12 h-12 invert" aria-hidden="true">
                        <h3 class="font-display font-black text-3xl mt-3 leading-tight">Search by what's in your fridge</h3>
                        <p class="font-sans text-cream/80 mt-2 max-w-md">Type the ingredients you already have. We'll match recipes by overlap percentage and show what you're missing.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-ingredient-pill color="mustard" icon="/img/icons/doodle/leaf.svg">Spinach</x-ingredient-pill>
                        <x-ingredient-pill color="tomato" icon="/img/icons/doodle/chili.svg">Tomato</x-ingredient-pill>
                        <x-ingredient-pill color="cream">Pasta</x-ingredient-pill>
                    </div>
                </div>

                {{-- AI planner --}}
                <div class="bg-sage text-cream rounded-2xl border-2 border-ink p-5 shadow-paper-sm flex flex-col justify-between">
                    <img src="/img/icons/doodle/calendar.svg" alt="" class="w-9 h-9 invert" aria-hidden="true">
                    <div>
                        <h3 class="font-display font-bold text-xl leading-tight">AI meal planner</h3>
                        <p class="text-sm text-cream/80 mt-1">Full week, customized to your diet</p>
                    </div>
                </div>

                {{-- Shopping --}}
                <div class="bg-mustard text-ink rounded-2xl border-2 border-ink p-5 shadow-paper-sm flex flex-col justify-between">
                    <img src="/img/icons/doodle/check.svg" alt="" class="w-9 h-9" aria-hidden="true">
                    <div>
                        <h3 class="font-display font-bold text-xl leading-tight">Smart shopping lists</h3>
                        <p class="text-sm text-ink/70 mt-1">Auto-grouped by category</p>
                    </div>
                </div>

                {{-- Favorites --}}
                <div class="bg-tomato text-cream rounded-2xl border-2 border-ink p-5 shadow-paper-sm flex flex-col justify-between">
                    <img src="/img/icons/doodle/heart.svg" alt="" class="w-9 h-9 invert" aria-hidden="true">
                    <div>
                        <h3 class="font-display font-bold text-xl leading-tight">Favorite collections</h3>
                        <p class="text-sm text-cream/80 mt-1">Save what you love</p>
                    </div>
                </div>

                {{-- Nutrition --}}
                <div class="bg-rose text-ink rounded-2xl border-2 border-ink p-5 shadow-paper-sm flex flex-col justify-between">
                    <img src="/img/icons/doodle/dumbbell.svg" alt="" class="w-9 h-9" aria-hidden="true">
                    <div>
                        <h3 class="font-display font-bold text-xl leading-tight">Nutrition tracking</h3>
                        <p class="text-sm text-ink/70 mt-1">Cal, protein, carbs, fat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COMMUNITY WALL --}}
    <section class="py-20 px-6 bg-ivory">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <p class="font-doodle text-2xl text-tomato">straight from the community</p>
                <h2 class="font-display font-black text-5xl text-wine tracking-tight">FROM THE COOKBOOK KITCHEN</h2>
                <div class="flex justify-center mt-3"><x-squiggle-underline color="sage" width="w-72" /></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @php $cTilts = ['-3', '2', '-1', '3', '-2']; @endphp
                @foreach($community as $i => $r)
                    <x-recipe-card :recipe="$r" :tilt="$cTilts[$i] ?? '0'" class="max-w-xs" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="py-20 px-6">
        <div class="flex justify-center">
            <x-banner-sticker outer="wine" inner="mustard" tilt="1">
                Pour without regret · Sip with intention
            </x-banner-sticker>
        </div>
    </section>

    <x-wave-divider from="cream" to="cocoa" :variant="2" />

    {{-- FOOTER --}}
    <footer class="bg-cocoa text-cream py-16 px-6 -mt-px">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-10">
            <div>
                <div class="flex items-center gap-3">
                    <img src="/img/mascotCOOKBOOK.png" alt="" aria-hidden="true" class="h-14 w-14 rounded-full ring-2 ring-cream">
                    <span class="font-display font-black text-3xl">CookBook</span>
                </div>
                <p class="font-doodle text-xl text-cream/70 mt-3">your AI cooking buddy</p>
            </div>

            <div>
                <p class="font-chip text-xs uppercase tracking-wider text-cream/50 mb-3">Get cooking</p>
                <ul class="space-y-2">
                    <li><a href="{{ url('/explore') }}" class="hover:text-mustard">Explore recipes</a></li>
                    <li><a href="{{ url('/planner') }}" class="hover:text-mustard">Meal planner</a></li>
                    <li><a href="{{ url('/shopping-list') }}" class="hover:text-mustard">Shopping list</a></li>
                    <li><a href="{{ url('/styleguide') }}" class="hover:text-mustard">Style guide</a></li>
                </ul>
            </div>

            <div>
                <p class="font-chip text-xs uppercase tracking-wider text-cream/50 mb-3">Newsletter</p>
                <p class="text-sm text-cream/80 mb-3">Fresh recipes weekly. No spam, ever.</p>
                <form class="flex gap-2">
                    <input type="email" placeholder="you@kitchen.com"
                           class="flex-1 px-4 py-2 rounded-full border-2 border-cream/30 bg-cocoa text-cream placeholder:text-cream/40 focus:border-mustard outline-none text-sm">
                    <button type="submit" class="px-5 py-2 rounded-full bg-mustard text-ink font-chip font-bold uppercase text-xs tracking-wider hover:bg-burnt transition-colors">Subscribe</button>
                </form>
            </div>
        </div>

        <p class="text-xs text-cream/50 max-w-3xl mx-auto text-center mt-12 leading-relaxed">
            Food emoji by <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a> —
            licensed under <a href="https://creativecommons.org/licenses/by-sa/4.0/" class="underline hover:text-mustard">CC BY-SA 4.0</a>.
            Recipe data from <a href="https://themealdb.com" class="underline hover:text-mustard">TheMealDB</a>.
            Built with Laravel + Blade + Tailwind + Alpine.
        </p>
    </footer>
</body>
</html>
