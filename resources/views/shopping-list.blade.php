<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shopping list · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav active="shopping-list" />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-3xl mx-auto">

            <div class="text-center mb-10">
                <p class="font-doodle text-3xl text-tomato">{{ $list->name }}</p>
                <h1 class="font-display font-black text-5xl sm:text-6xl text-wine tracking-tight">SHOPPING LIST</h1>
                <p class="font-sans text-espresso/70 mt-3">Pantry-aware · auto-grouped · ready to roll</p>
                <div class="flex justify-center mt-3"><x-squiggle-underline color="sage" /></div>
            </div>

            @if($itemsByCategory->isEmpty())
                <div class="text-center py-16 bg-ivory border-2 border-ink border-dashed rounded-2xl p-10">
                    <img src="/img/icons/doodle/empty-plate.svg" alt="" class="w-32 mx-auto opacity-60" aria-hidden="true">
                    <p class="font-doodle text-3xl text-espresso/70 mt-4">your list is empty</p>
                    <p class="font-sans text-espresso/60 mt-2 max-w-md mx-auto">Generate one from this week's meal plan.</p>
                    <form method="POST" action="{{ url('/shopping-list/generate') }}" class="mt-6">
                        @csrf
                        <button class="font-display font-bold uppercase tracking-wide bg-tomato text-cream px-6 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                            Generate from meal plan
                        </button>
                    </form>
                </div>
            @else
                <div class="space-y-8">
                    @php
                        $categoryColors = [
                            'vegetables' => 'sage',
                            'dairy'      => 'cream',
                            'protein'    => 'tomato',
                            'grains'     => 'mustard',
                            'spices'     => 'wine',
                            'condiments' => 'rose',
                            'other'      => 'cocoa',
                        ];
                    @endphp

                    @foreach($itemsByCategory as $category => $items)
                        <section>
                            <div class="mb-3">
                                <x-sticker-label color="{{ $categoryColors[$category] ?? 'mustard' }}">{{ $category }}</x-sticker-label>
                            </div>
                            <ul class="space-y-2">
                                @foreach($items as $item)
                                    <li x-data="{ done: {{ $item->is_completed ? 'true' : 'false' }} }"
                                        class="bg-ivory border-2 border-ink rounded-full shadow-paper-sm px-4 py-3 flex items-center gap-3 transition-all"
                                        :class="done ? 'opacity-40' : ''">
                                        <button @click="
                                            done = !done;
                                            fetch('/shopping-list/items/{{ $item->id }}/toggle', {
                                                method: 'POST',
                                                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                                            });"
                                                class="shrink-0 w-7 h-7 rounded-md border-2 border-ink flex items-center justify-center bg-cream hover:bg-mustard transition-colors"
                                                aria-label="Toggle {{ $item->ingredient_name }}">
                                            <img src="/img/icons/doodle/check.svg" alt="" class="w-5 h-5" x-show="done" x-cloak>
                                        </button>
                                        <span class="flex-1 capitalize relative">
                                            <span class="font-sans" :class="done ? 'line-through' : ''">{{ $item->ingredient_name }}</span>
                                        </span>
                                        @if($item->quantity)
                                            <span class="font-chip text-xs uppercase tracking-wider text-espresso/60 shrink-0">{{ $item->quantity }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>

                <form method="POST" action="{{ url('/shopping-list/generate') }}" class="mt-10 text-center">
                    @csrf
                    <button class="font-doodle text-xl text-espresso/70 hover:text-tomato underline">
                        regenerate from this week's plan →
                    </button>
                </form>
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
