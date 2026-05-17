<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Meal planner · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav active="planner" />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-7xl mx-auto" x-data="planner()" x-cloak>

            {{-- Heading + AI plan CTA --}}
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                <div>
                    <p class="font-doodle text-3xl text-tomato">your kitchen calendar</p>
                    <h1 class="font-display font-black text-5xl sm:text-6xl text-wine tracking-tight">MEAL PLANNER</h1>
                    <p class="font-sans text-espresso/70 mt-2">Drag a recipe onto any day. Auto-saves.</p>
                </div>
                <button @click="generateAI()" :disabled="aiLoading"
                        class="font-display font-bold uppercase tracking-wide bg-tomato text-cream px-6 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all disabled:opacity-50 flex items-center gap-2">
                    <img src="/img/mascotCOOKBOOK.png" alt="" class="w-6 h-6 rounded-full" aria-hidden="true">
                    <span x-show="!aiLoading">Generate AI plan</span>
                    <span x-show="aiLoading">Cooking ideas…</span>
                </button>
            </div>

            <div class="grid lg:grid-cols-12 gap-6">

                {{-- 7-day grid (drop targets) --}}
                <div class="lg:col-span-9">
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                        @php
                            $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                        @endphp
                        @foreach($days as $di => $dayName)
                            <div class="bg-ivory border-2 border-ink rounded-xl shadow-paper-sm p-3"
                                 style="transform: rotate({{ $di % 2 ? '-0.5' : '0.5' }}deg);">
                                <h3 class="font-display font-bold text-base text-wine text-center mb-2">{{ $dayName }}</h3>

                                @foreach(['breakfast', 'lunch', 'dinner'] as $meal)
                                    <div
                                        @dragover.prevent
                                        @dragenter.prevent="dragOver = '{{ $di }}-{{ $meal }}'"
                                        @dragleave="dragOver = null"
                                        @drop.prevent="drop({{ $di }}, '{{ $meal }}')"
                                        :class="dragOver === '{{ $di }}-{{ $meal }}' ? 'bg-mustard/40 border-mustard' : 'border-ink/30'"
                                        class="mt-2 p-2 border-2 border-dashed rounded-lg min-h-[68px] transition-colors">
                                        <p class="font-chip text-[9px] uppercase tracking-wider text-espresso/60">{{ $meal }}</p>
                                        <template x-if="slot({{ $di }}, '{{ $meal }}')">
                                            <div class="mt-1.5 group relative">
                                                <a :href="'/recipes/' + slot({{ $di }}, '{{ $meal }}').slug"
                                                   class="block bg-cream border-2 border-ink rounded-md overflow-hidden shadow-paper-sm hover:-translate-x-[1px] hover:-translate-y-[1px] hover:shadow-paper transition-all">
                                                    <template x-if="slot({{ $di }}, '{{ $meal }}').image">
                                                        <img :src="slot({{ $di }}, '{{ $meal }}').image" alt=""
                                                             class="w-full aspect-[3/2] object-cover" loading="lazy">
                                                    </template>
                                                    <template x-if="!slot({{ $di }}, '{{ $meal }}').image">
                                                        <div class="w-full aspect-[3/2] bg-mustard/40 flex items-center justify-center">
                                                            <img src="/img/icons/doodle/pot.svg" alt="" class="w-6 h-6 opacity-60" aria-hidden="true">
                                                        </div>
                                                    </template>
                                                    <p class="px-1.5 py-1 text-[11px] font-medium leading-tight line-clamp-2 text-ink" x-text="slot({{ $di }}, '{{ $meal }}').title"></p>
                                                </a>
                                                <button @click="remove({{ $di }}, '{{ $meal }}')"
                                                        title="Remove"
                                                        class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-wine text-cream text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow">×</button>
                                            </div>
                                        </template>
                                        <template x-if="!slot({{ $di }}, '{{ $meal }}')">
                                            <p class="font-doodle text-sm text-espresso/40 mt-1">drop here</p>
                                        </template>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    {{-- Toast --}}
                    <div x-show="toast" x-transition class="fixed bottom-8 left-1/2 -translate-x-1/2 bg-sage text-cream px-5 py-3 rounded-full font-display font-bold uppercase tracking-wider text-sm shadow-paper z-50">
                        <span x-text="toast"></span>
                    </div>
                </div>

                {{-- Recipe library (drag source) --}}
                <aside class="lg:col-span-3">
                    <div class="lg:sticky lg:top-28 bg-ivory border-2 border-ink rounded-2xl shadow-paper p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <img src="/img/icons/doodle/search.svg" alt="" class="w-6 h-6" aria-hidden="true">
                            <h2 class="font-display font-bold text-lg">Recipe library</h2>
                        </div>

                        <input type="text" x-model="filter" placeholder="search by name…"
                               class="w-full bg-cream border-2 border-ink rounded-full px-4 py-2 text-sm placeholder:text-espresso/40 focus:border-tomato focus:outline-none">

                        {{-- Cuisine chip filter --}}
                        <div class="mt-3">
                            <p class="font-chip text-[9px] uppercase tracking-wider text-espresso/60 mb-1.5">Cuisine</p>
                            <div class="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto pr-1">
                                <button type="button"
                                        @click="activeCuisine = null"
                                        :class="!activeCuisine ? 'bg-wine text-cream border-cocoa' : 'bg-cream text-ink border-ink hover:bg-mustard/40'"
                                        class="px-2.5 py-1 rounded-lg border-2 font-chip text-[10px] font-bold uppercase tracking-[0.06em] transition-colors">
                                    All
                                </button>
                                @foreach($cuisines as $c)
                                    <button type="button"
                                            @click="activeCuisine = '{{ $c }}'"
                                            :class="activeCuisine === '{{ $c }}' ? 'bg-wine text-cream border-cocoa' : 'bg-cream text-ink border-ink hover:bg-mustard/40'"
                                            class="px-2.5 py-1 rounded-lg border-2 font-chip text-[10px] font-bold uppercase tracking-[0.06em] transition-colors">
                                        {{ $c }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <p class="font-chip text-[10px] uppercase tracking-wider text-espresso/60 mt-3 mb-1">
                            <span x-text="filteredRecipes().length"></span> recipe(s)<span x-show="activeCuisine"> · <span x-text="activeCuisine"></span></span>
                        </p>

                        <div class="mt-1 max-h-[55vh] overflow-y-auto space-y-2 pr-1">
                            <template x-for="r in filteredRecipes()" :key="r.id">
                                <div draggable="true"
                                     @dragstart="dragging = r"
                                     @dragend="dragging = null"
                                     class="bg-cream border-2 border-ink rounded-lg cursor-grab active:cursor-grabbing overflow-hidden shadow-paper-sm hover:-translate-x-[1px] hover:-translate-y-[1px] hover:shadow-paper transition-all">
                                    <div class="flex items-center gap-2 p-1.5">
                                        <template x-if="r.image">
                                            <img :src="r.image" alt="" class="w-12 h-12 rounded object-cover border border-ink/20" aria-hidden="true">
                                        </template>
                                        <template x-if="!r.image">
                                            <div class="w-12 h-12 rounded bg-mustard/40 flex items-center justify-center">
                                                <img src="/img/icons/doodle/pot.svg" alt="" class="w-5 h-5 opacity-60" aria-hidden="true">
                                            </div>
                                        </template>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-medium line-clamp-1" x-text="r.title"></p>
                                            <p class="font-chip text-[9px] uppercase tracking-wider text-espresso/60" x-text="r.cuisine"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <p x-show="filteredRecipes().length === 0" class="text-center font-doodle text-espresso/60 py-4">no matches</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <footer class="bg-cocoa text-cream py-8 px-6 mt-12 -mb-px">
        <p class="text-xs text-cream/60 max-w-3xl mx-auto text-center">
            Recipe data from <a href="https://themealdb.com" class="underline hover:text-mustard">TheMealDB</a> ·
            Food emoji by <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a> · CC BY-SA 4.0
        </p>
    </footer>

    <script>
        function planner() {
            return {
                items: @json($items),
                recipes: @json($recipes),
                dragging: null,
                dragOver: null,
                filter: '',
                activeCuisine: null,
                toast: '',
                aiLoading: false,
                filteredRecipes() {
                    const q = this.filter.trim().toLowerCase();
                    return this.recipes.filter(r => {
                        if (this.activeCuisine && r.cuisine !== this.activeCuisine) return false;
                        if (!q) return true;
                        return r.title.toLowerCase().includes(q) || (r.cuisine || '').toLowerCase().includes(q);
                    });
                },
                slot(day, meal) {
                    return this.items.find(i => i.day === day && i.meal === meal)?.recipe ?? null;
                },
                async drop(day, meal) {
                    this.dragOver = null;
                    if (!this.dragging) return;
                    const recipe = this.dragging;
                    this.dragging = null;
                    this.items = this.items.filter(i => !(i.day === day && i.meal === meal));
                    this.items.push({ day, meal, recipe });
                    this.showToast('Saved');
                    try {
                        await fetch('/planner/place', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ day, meal_time: meal, recipe_id: recipe.id }),
                        });
                    } catch (e) { console.error(e); }
                },
                async remove(day, meal) {
                    this.items = this.items.filter(i => !(i.day === day && i.meal === meal));
                    try {
                        await fetch('/planner/remove', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ day, meal_time: meal }),
                        });
                    } catch (e) { console.error(e); }
                },
                showToast(msg) {
                    this.toast = msg;
                    clearTimeout(this._t);
                    this._t = setTimeout(() => this.toast = '', 1200);
                },
                async generateAI() {
                    this.aiLoading = true;
                    // Warn the user if they try to navigate while we're saving
                    const beforeUnload = (e) => { e.preventDefault(); e.returnValue = ''; };
                    window.addEventListener('beforeunload', beforeUnload);

                    try {
                        const res = await fetch('/ai/meal-plan', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ days: 7, calories: 2000, diet: 'balanced' }),
                        });
                        const data = await res.json();
                        if (!data || !data.days) throw new Error('no plan returned');

                        // Map AI titles to seeded recipes (fuzzy match on first word, fall back to unused random)
                        const newItems = [];
                        const used = new Set();
                        data.days.forEach((d, idx) => {
                            ['breakfast','lunch','dinner'].forEach(meal => {
                                const title = d.meals?.[meal]?.title;
                                if (!title) return;
                                const firstWord = title.toLowerCase().split(' ')[0];
                                const match = this.recipes.find(r => !used.has(r.id) && r.title.toLowerCase().includes(firstWord))
                                          ?? this.recipes.find(r => !used.has(r.id))
                                          ?? this.recipes[Math.floor(Math.random() * this.recipes.length)];
                                if (match) {
                                    used.add(match.id);
                                    newItems.push({ day: idx, meal, recipe: match });
                                }
                            });
                        });

                        if (newItems.length === 0) throw new Error('no matches');

                        // Optimistic UI: show the plan immediately
                        this.items = newItems;
                        this.showToast('Saving…');

                        // Single atomic POST — replaces the whole week server-side in one transaction
                        const saveRes = await fetch('/planner/place-bulk', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({
                                replace: true,
                                items: newItems.map(i => ({ day: i.day, meal_time: i.meal, recipe_id: i.recipe.id })),
                            }),
                        });

                        if (!saveRes.ok) throw new Error('save failed ' + saveRes.status);
                        const saveData = await saveRes.json();
                        this.showToast('AI plan saved (' + saveData.count + ' meals)');
                    } catch (e) {
                        console.error(e);
                        this.showToast('Try again?');
                    } finally {
                        window.removeEventListener('beforeunload', beforeUnload);
                        this.aiLoading = false;
                    }
                },
            }
        }
    </script>
</body>
</html>
