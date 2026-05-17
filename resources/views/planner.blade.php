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
                                            <div class="mt-1 flex items-start gap-2 group">
                                                <a :href="'/recipes/' + slot({{ $di }}, '{{ $meal }}').slug" class="flex-1">
                                                    <p class="text-xs font-medium leading-tight line-clamp-2 text-ink hover:text-tomato" x-text="slot({{ $di }}, '{{ $meal }}').title"></p>
                                                </a>
                                                <button @click="remove({{ $di }}, '{{ $meal }}')"
                                                        class="text-espresso/50 hover:text-tomato opacity-0 group-hover:opacity-100 transition-opacity text-sm leading-none">×</button>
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
                        <input type="text" x-model="filter" placeholder="search…"
                               class="w-full bg-cream border-2 border-ink rounded-full px-4 py-2 text-sm placeholder:text-espresso/40 focus:border-tomato focus:outline-none">

                        <div class="mt-4 max-h-[60vh] overflow-y-auto space-y-2 pr-1">
                            <template x-for="r in filteredRecipes()" :key="r.id">
                                <div draggable="true"
                                     @dragstart="dragging = r"
                                     @dragend="dragging = null"
                                     class="p-2 bg-cream border-2 border-ink rounded-lg cursor-grab active:cursor-grabbing flex items-center gap-2 hover:bg-mustard/40 transition-colors">
                                    <template x-if="r.image">
                                        <img :src="r.image" alt="" class="w-10 h-10 rounded object-cover" aria-hidden="true">
                                    </template>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-medium line-clamp-1" x-text="r.title"></p>
                                        <p class="font-chip text-[9px] uppercase tracking-wider text-espresso/60" x-text="r.cuisine"></p>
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
                toast: '',
                aiLoading: false,
                filteredRecipes() {
                    const q = this.filter.trim().toLowerCase();
                    if (!q) return this.recipes;
                    return this.recipes.filter(r => r.title.toLowerCase().includes(q) || (r.cuisine || '').toLowerCase().includes(q));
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
