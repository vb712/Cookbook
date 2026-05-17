<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="mb-10">
                <p class="font-doodle text-3xl text-tomato">hey, {{ $user->name }}!</p>
                <h1 class="font-display font-black text-5xl sm:text-6xl text-wine tracking-tight">HERE'S WHAT'S COOKING</h1>
                <div class="mt-2"><x-squiggle-underline width="w-72" /></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 auto-rows-min">

                {{-- LARGE: AI suggestion --}}
                <div class="md:col-span-2 md:row-span-2 bg-wine text-cream rounded-2xl border-2 border-ink shadow-paper p-7 relative overflow-hidden flex flex-col"
                     x-data="aiSuggestion()">
                    <div class="absolute inset-0 bg-doodles opacity-[0.05] pointer-events-none"></div>
                    <div class="relative flex items-center gap-3 mb-3">
                        <img src="/img/mascotCOOKBOOK.png" alt="" class="w-12 h-12 rounded-full ring-2 ring-cream" aria-hidden="true">
                        <div>
                            <p class="font-doodle text-xl text-mustard">CookBook AI suggests</p>
                            <h2 class="font-display font-bold text-2xl">Recipe of the day</h2>
                        </div>
                    </div>

                    <div class="relative flex-1 flex flex-col justify-end">
                        <template x-if="loading">
                            <div class="border-2 border-dashed border-cream/30 rounded-2xl p-6 animate-pulse">
                                <div class="h-4 bg-cream/20 rounded w-3/4 mb-3"></div>
                                <div class="h-4 bg-cream/20 rounded w-1/2"></div>
                            </div>
                        </template>

                        <template x-if="!loading && !recipe">
                            <div>
                                <h3 class="font-display font-bold text-3xl leading-tight">{{ $recommended?->title }}</h3>
                                <p class="mt-2 text-cream/80 line-clamp-3">{{ $recommended?->description }}</p>
                                <div class="flex gap-3 mt-4 flex-wrap">
                                    <a href="{{ url('/recipes/'.($recommended?->slug ?? '')) }}" class="font-display font-bold uppercase tracking-wide text-sm bg-mustard text-ink px-5 py-2 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                                        Try it
                                    </a>
                                    <button @click="generate()" class="font-display font-bold uppercase tracking-wide text-sm border-2 border-cream text-cream bg-transparent px-5 py-2 rounded-full hover:bg-cream hover:text-wine transition-colors">
                                        Generate fresh idea
                                    </button>
                                </div>
                            </div>
                        </template>

                        <template x-if="!loading && recipe">
                            <div>
                                <p class="font-doodle text-xl text-mustard mb-1">freshly AI-generated</p>
                                <h3 class="font-display font-bold text-3xl leading-tight" x-text="recipe.title"></h3>
                                <p class="mt-2 text-cream/80 line-clamp-3" x-text="recipe.description"></p>
                                <div class="grid grid-cols-3 gap-2 mt-3 text-sm">
                                    <div><span class="font-bold text-mustard" x-text="recipe.cook_time + ' min'"></span></div>
                                    <div><span class="font-bold text-mustard" x-text="recipe.calories + ' cal'"></span></div>
                                    <div><span class="font-bold text-mustard" x-text="recipe.protein + 'g protein'"></span></div>
                                </div>
                                <button @click="generate()" class="mt-4 font-doodle text-lg text-mustard hover:text-cream underline">try another →</button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- MEDIUM: meal plan preview (compact, same as original layout) --}}
                <div class="bg-sage text-cream rounded-2xl border-2 border-ink shadow-paper-sm p-5 flex flex-col justify-between">
                    <div>
                        <img src="/img/icons/doodle/calendar.svg" alt="" class="w-8 h-8 invert" aria-hidden="true">
                        <h3 class="font-display font-bold text-xl mt-2">This week</h3>
                        <p class="text-sm text-cream/80 mt-1">
                            @if($hasWeeklyPlan)
                                {{ $plannedMeals }} {{ Str::plural('meal', $plannedMeals) }} planned
                            @else
                                no meals planned yet
                            @endif
                        </p>
                    </div>
                    <div class="grid grid-cols-7 gap-1 mt-4">
                        @foreach(['M','T','W','T','F','S','S'] as $d)
                            <div class="aspect-square rounded bg-cream/20 flex items-center justify-center text-xs font-bold">{{ $d }}</div>
                        @endforeach
                    </div>
                    <a href="{{ url('/planner') }}" class="mt-4 font-chip text-xs uppercase tracking-wider underline">Open planner →</a>
                </div>

                {{-- SMALL: favorites count --}}
                <div class="bg-ivory border-2 border-ink rounded-2xl shadow-paper-sm p-5 flex items-center gap-4">
                    <img src="/img/icons/doodle/heart.svg" alt="" class="w-12 h-12" aria-hidden="true">
                    <div>
                        <p class="font-display font-black text-4xl text-wine leading-none">{{ $favCount }}</p>
                        <p class="font-chip text-xs uppercase tracking-wider text-espresso/60 mt-1">Saved recipes</p>
                    </div>
                </div>

                {{-- AI tip sticky --}}
                <div class="flex justify-center md:justify-start">
                    <x-sticky-note color="mustard" tilt="-2">
                        Pro tip from CookBook AI: salt your pasta water until it tastes like the sea — it's the only chance to season the pasta itself.
                    </x-sticky-note>
                </div>

                {{-- SMALL: top cuisines (center column) --}}
                <div class="bg-olive text-cream rounded-2xl border-2 border-ink shadow-paper-sm p-5 flex flex-col">
                    <div class="flex items-center gap-2 mb-3">
                        <img src="/img/icons/doodle/spoon.svg" alt="" class="w-7 h-7 invert" aria-hidden="true">
                        <h3 class="font-display font-bold text-lg">Top cuisines</h3>
                    </div>
                    @if($hasWeeklyPlan && $cuisineBreakdown->count())
                        <div class="space-y-2 flex-1">
                            @foreach($cuisineBreakdown->take(3) as $cuisine => $stat)
                                <div>
                                    <div class="flex items-baseline justify-between text-xs leading-none mb-1">
                                        <span class="font-medium truncate pr-2">{{ $cuisine }}</span>
                                        <span class="font-display font-bold text-mustard text-sm shrink-0">{{ $stat['percentage'] }}%</span>
                                    </div>
                                    <div class="h-1.5 bg-cream/20 rounded-full overflow-hidden">
                                        <div class="h-full bg-mustard rounded-full" style="width: {{ $stat['percentage'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-cream/60 mt-3">
                            top {{ min(3, $cuisineBreakdown->count()) }} of {{ $cuisineBreakdown->count() }} planned
                        </p>
                    @else
                        <p class="font-doodle text-base text-cream/70 leading-snug flex-1">
                            plan some meals to see your cuisine mix
                        </p>
                    @endif
                </div>

                {{-- Nutrition --}}
                <div class="bg-rose text-ink rounded-2xl border-2 border-ink shadow-paper-sm p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <img src="/img/icons/doodle/dumbbell.svg" alt="" class="w-7 h-7" aria-hidden="true">
                        <h3 class="font-display font-bold text-lg">
                            @if($hasWeeklyPlan)
                                {{ $plannedMeals }} {{ Str::plural('meal', $plannedMeals) }} planned
                            @else
                                This week
                            @endif
                        </h3>
                    </div>
                    @if($hasWeeklyPlan)
                        <ul class="space-y-1 text-sm">
                            <li class="flex justify-between"><span>Calories</span><span class="font-bold">{{ number_format($nutrition['calories']) }}</span></li>
                            <li class="flex justify-between"><span>Protein</span><span class="font-bold">{{ $nutrition['protein'] }}g</span></li>
                            <li class="flex justify-between"><span>Carbs</span><span class="font-bold">{{ $nutrition['carbs'] }}g</span></li>
                            <li class="flex justify-between"><span>Fat</span><span class="font-bold">{{ $nutrition['fat'] }}g</span></li>
                        </ul>
                        <p class="font-chip text-[10px] uppercase tracking-wider text-ink/60 mt-3">
                            ≈ {{ $plannedMeals ? number_format($nutrition['calories'] / $plannedMeals) : 0 }} cal / meal avg
                        </p>
                    @else
                        <p class="font-doodle text-base text-ink/70 leading-snug">no meals planned yet — drop recipes into the <a href="{{ url('/planner') }}" class="underline">planner</a> to see totals</p>
                    @endif
                </div>
            </div>

            {{-- AI Chat (moved above favorites per feedback) --}}
            <section class="mt-16 max-w-3xl mx-auto" x-data="aiChat()">
                <div class="text-center mb-6">
                    <p class="font-doodle text-2xl text-tomato">stuck on what to make?</p>
                    <h2 class="font-display font-black text-3xl text-wine">ASK COOKBOOK AI</h2>
                </div>

                <div class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-5">
                    <form @submit.prevent="send()" class="flex gap-3">
                        <input type="text" x-model="message" :disabled="loading"
                               placeholder="e.g., what can I make with eggs and spinach?"
                               class="flex-1 bg-cream border-2 border-ink rounded-full px-4 py-2.5 placeholder:text-espresso/40 focus:border-tomato focus:outline-none disabled:opacity-50">
                        <button type="submit" :disabled="loading || !message"
                                class="font-display font-bold uppercase tracking-wide text-sm bg-tomato text-cream px-5 py-2.5 rounded-full shadow-paper-sm hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-none transition-all disabled:opacity-50">
                            <span x-show="!loading">Ask</span>
                            <span x-show="loading">…</span>
                        </button>
                    </form>

                    <template x-if="reply">
                        <div class="mt-4 p-4 bg-mustard/30 border-2 border-dashed border-mustard rounded-xl">
                            <p class="font-doodle text-lg leading-snug" x-text="reply"></p>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Recent favorites (moved below AI chat per feedback) --}}
            @if($recentFavorites->isNotEmpty())
                <section class="mt-16">
                    <h2 class="font-display font-black text-3xl text-wine mb-2">Your recent favorites</h2>
                    <x-squiggle-underline color="tomato" />
                    <div class="grid sm:grid-cols-3 gap-6 mt-6">
                        @foreach($recentFavorites as $i => $r)
                            <x-recipe-card :recipe="$r" :tilt="['-1','0','1'][$i] ?? '0'" />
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

    <script>
        function aiSuggestion() {
            return {
                loading: false,
                recipe: null,
                async generate() {
                    this.loading = true;
                    try {
                        const res = await fetch('/ai/generate-recipe', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' },
                            body: JSON.stringify({ prompt: 'a {{ $user->dietary_preference ?? "balanced" }} recipe I can make tonight' }),
                        });
                        const data = await res.json();
                        if (data && data.title) this.recipe = data;
                    } catch (e) { console.error(e); }
                    this.loading = false;
                },
            }
        }
        function aiChat() {
            return {
                message: '', reply: '', loading: false,
                async send() {
                    if (!this.message) return;
                    const userMsg = this.message;
                    this.message = '';
                    this.loading = true;
                    this.reply = '';
                    try {
                        const res = await fetch('/ai/chat', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ message: userMsg }),
                        });
                        const reader = res.body.getReader();
                        const dec = new TextDecoder();
                        let buf = '';
                        while (true) {
                            const { value, done } = await reader.read();
                            if (done) break;
                            buf += dec.decode(value);
                            const lines = buf.split("\n\n");
                            buf = lines.pop();
                            for (const block of lines) {
                                const m = block.match(/^data: (.+)$/);
                                if (!m || m[1] === '[DONE]') continue;
                                try { this.reply += JSON.parse(m[1]).delta || ''; } catch(e){}
                            }
                        }
                    } catch (e) { console.error(e); this.reply = 'Hmm, something went wrong — try again?'; }
                    this.loading = false;
                },
            }
        }
    </script>
</body>
</html>
