<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Styleguide · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">
    <div class="relative z-10 max-w-6xl mx-auto px-6 py-16 space-y-20">

        {{-- Header --}}
        <header class="text-center space-y-4">
            <p class="font-doodle text-2xl text-tomato">CookBook visual system</p>
            <h1 class="font-display font-black text-7xl sm:text-8xl tracking-tight text-wine">STYLEGUIDE</h1>
            <div class="flex justify-center"><x-squiggle-underline width="w-60" /></div>
            <p class="text-espresso/80 max-w-2xl mx-auto">Every design token + component from our cooking :), live and clickable.</p>
        </header>

        {{-- Palette --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Palette</h2>
            <x-squiggle-underline color="tomato" />
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
                @php
                    $colors = [
                        ['cream',    '#F5EBD8', 'text-ink'],
                        ['ivory',    '#FAF3E3', 'text-ink'],
                        ['ink',      '#1F1A14', 'text-cream'],
                        ['espresso', '#3C2A1E', 'text-cream'],
                        ['wine',     '#6A1B1A', 'text-cream'],
                        ['tomato',   '#D14B3D', 'text-cream'],
                        ['burnt',    '#E27849', 'text-cream'],
                        ['mustard',  '#E8B53B', 'text-ink'],
                        ['sage',     '#7B8E5C', 'text-cream'],
                        ['olive',    '#3F4A2A', 'text-cream'],
                        ['rose',     '#D8A28A', 'text-ink'],
                        ['cocoa',    '#4A2C1A', 'text-cream'],
                    ];
                @endphp
                @foreach($colors as [$name, $hex, $textColor])
                    <div class="rounded-xl border-2 border-ink overflow-hidden shadow-paper-sm">
                        <div class="aspect-[5/3] flex flex-col justify-end p-4 bg-{{ $name }} {{ $textColor }}">
                            <p class="font-display font-bold text-lg leading-none">{{ $name }}</p>
                            <p class="font-chip text-xs uppercase tracking-wider opacity-80">{{ $hex }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Typography --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Typography</h2>
            <x-squiggle-underline color="sage" />
            <div class="mt-6 space-y-6 bg-ivory border-2 border-ink rounded-2xl shadow-paper p-8">
                <div>
                    <p class="font-chip text-xs uppercase tracking-wider text-espresso/60">Fraunces · Display</p>
                    <p class="font-display font-black text-7xl leading-none">Cook Book</p>
                </div>
                <div>
                    <p class="font-chip text-xs uppercase tracking-wider text-espresso/60">Caveat · Doodle accent</p>
                    <p class="font-doodle text-3xl">A pinch of love, a dash of chaos</p>
                </div>
                <div>
                    <p class="font-chip text-xs uppercase tracking-wider text-espresso/60">Inter · Body</p>
                    <p class="text-base">Sauté the onions in olive oil until translucent. Add garlic and stir for 30 seconds, then pour in the crushed tomatoes.</p>
                </div>
                <div>
                    <p class="font-chip text-xs uppercase tracking-wider text-espresso/60">Archivo · Chip / sticker</p>
                    <p class="font-chip font-bold uppercase tracking-[0.08em]">VEGETARIAN · 30 MIN · AI PICK</p>
                </div>
                <div>
                    <p class="font-chip text-xs uppercase tracking-wider text-espresso/60">Shadows Into Light Two · Handwritten</p>
                    <p class="font-hand text-2xl">scribbled in the margin of a 1970s cookbook</p>
                </div>
            </div>
        </section>

        {{-- Sticker labels --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Sticker labels</h2>
            <x-squiggle-underline color="mustard" />
            <div class="flex flex-wrap gap-3 mt-6">
                <x-sticker-label color="mustard">VEGETARIAN</x-sticker-label>
                <x-sticker-label color="tomato">SPICY</x-sticker-label>
                <x-sticker-label color="sage">HIGH PROTEIN</x-sticker-label>
                <x-sticker-label color="wine">30 MIN</x-sticker-label>
                <x-sticker-label color="cream">LOW CAL</x-sticker-label>
                <x-sticker-label color="rose">DESSERT</x-sticker-label>
                <x-sticker-label color="cocoa">AI PICK</x-sticker-label>
            </div>
        </section>

        {{-- CTAs --}}
        <section>
            <h2 class="font-display text-4xl mb-2">CTAs</h2>
            <x-squiggle-underline color="tomato" />
            <div class="flex flex-wrap gap-4 mt-6 items-center">
                <x-paper-cta>Explore recipes</x-paper-cta>
                <x-paper-cta color="wine">Save recipe</x-paper-cta>
                <x-paper-cta color="mustard">Generate plan</x-paper-cta>
                <x-ghost-cta>Cancel</x-ghost-cta>
            </div>
        </section>

        {{-- Ingredient pills --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Ingredient pills</h2>
            <x-squiggle-underline color="sage" />
            <div class="flex flex-wrap gap-2 mt-6">
                <x-ingredient-pill color="sage" icon="/img/icons/doodle/leaf.svg">Spinach</x-ingredient-pill>
                <x-ingredient-pill color="mustard" icon="/img/icons/doodle/flame.svg">Chili flakes</x-ingredient-pill>
                <x-ingredient-pill color="tomato" icon="/img/icons/doodle/chili.svg">Tomato</x-ingredient-pill>
                <x-ingredient-pill color="rose">Strawberry</x-ingredient-pill>
                <x-ingredient-pill color="cream" icon="/img/icons/doodle/pot.svg">Flour</x-ingredient-pill>
            </div>
        </section>

        {{-- Sticky note --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Sticky doodle note</h2>
            <x-squiggle-underline color="mustard" />
            <div class="mt-6 grid sm:grid-cols-2 gap-8 items-start">
                <x-sticky-note>
                    Pro tip from CookBook AI: roast garlic with the skin on — it spreads like butter.
                </x-sticky-note>
                <x-sticky-note color="rose" tilt="-3">
                    Use leftover pasta water to thicken the sauce — that's chef magic.
                </x-sticky-note>
            </div>
        </section>

        {{-- Banner sticker --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Banner sticker</h2>
            <x-squiggle-underline color="wine" />
            <div class="mt-6 flex justify-center">
                <x-banner-sticker>Cook without stress · Eat with intention</x-banner-sticker>
            </div>
        </section>

        {{-- Recipe cards --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Recipe cards</h2>
            <x-squiggle-underline color="tomato" />
            <div class="grid sm:grid-cols-3 gap-6 mt-8">
                @php
                    $demo = [
                        (object)['title'=>'Tomato Basil Pasta','image'=>'/img/recipes/pasta-1.jpg','cook_time'=>25,'calories'=>420,'cuisine'=>'Italian','description'=>'Rustic, warm, weeknight perfect','slug'=>'#'],
                        (object)['title'=>'Garden Salad Bowl','image'=>'/img/recipes/salad-2.jpg','cook_time'=>10,'calories'=>180,'cuisine'=>'Vegan','description'=>'Crisp, fresh, sunshine on a plate','slug'=>'#'],
                        (object)['title'=>'Chicken Tikka Curry','image'=>'/img/recipes/curry-1.jpg','cook_time'=>45,'calories'=>520,'cuisine'=>'Indian','description'=>'Slow-simmered, deeply spiced','slug'=>'#'],
                    ];
                    $tilts = ['-2', '0', '2'];
                @endphp
                @foreach($demo as $i => $r)
                    <x-recipe-card :recipe="$r" :tilt="$tilts[$i]" />
                @endforeach
            </div>
        </section>

        {{-- Wave dividers --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Wave dividers</h2>
            <x-squiggle-underline color="sage" />
            <div class="mt-6 space-y-1">
                @foreach([
                    ['wine','cream',1],['wine','cream',2],['wine','cream',3],
                    ['olive','cream',1],['olive','cream',2],['olive','cream',3],
                    ['cream','cocoa',1],['cream','cocoa',2],['cream','cocoa',3],
                ] as [$f,$t,$v])
                    <div>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60 pb-1">{{ $f }} → {{ $t }} · variant {{ $v }}</p>
                        <x-wave-divider :from="$f" :to="$t" :variant="$v" />
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Doodle icons grid --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Doodle icons</h2>
            <x-squiggle-underline color="ink" />
            <div class="grid grid-cols-4 sm:grid-cols-8 gap-4 mt-6">
                @php
                    $icons = ['heart','bookmark','timer','plus','check','spoon','fork','knife','pot','flame','leaf','chili','search','calendar','empty-plate','dumbbell'];
                @endphp
                @foreach($icons as $i)
                    <div class="bg-ivory border-2 border-ink rounded-xl shadow-paper-sm p-4 flex flex-col items-center gap-2">
                        <img src="/img/icons/doodle/{{ $i }}.svg" alt="{{ $i }}" class="w-10 h-10">
                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/70">{{ $i }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Mascot + hero illustration --}}
        <section>
            <h2 class="font-display text-4xl mb-2">Brand artwork</h2>
            <x-squiggle-underline color="wine" />
            <div class="grid sm:grid-cols-2 gap-6 mt-6">
                <div class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6 flex flex-col items-center">
                    <img src="/img/mascotCOOKBOOK.png" alt="CookBook mascot" class="h-40 w-40 rounded-full ring-4 ring-ink">
                    <p class="font-doodle text-2xl mt-3">your AI cooking buddy</p>
                </div>
                <div class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6">
                    <img src="/img/illustrations/Gemini_Generated_Image_4tkugf4tkugf4tku.png" alt="Vintage pantry" class="w-full h-auto rounded-lg">
                </div>
            </div>
        </section>

        <footer class="text-center pt-12 pb-4">
            <p class="font-doodle text-2xl text-espresso/70">that's the spice rack — now go cook something good</p>
            <a href="{{ url('/') }}" class="font-chip text-sm uppercase tracking-widest text-tomato hover:underline mt-2 inline-block">← back to the kitchen</a>
        </footer>
    </div>
</body>
</html>
