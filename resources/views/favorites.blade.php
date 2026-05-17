<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Favorites · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav active="favorites" />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="text-center mb-10">
                <p class="font-doodle text-3xl text-tomato">recipes you love</p>
                <h1 class="font-display font-black text-5xl sm:text-6xl text-wine tracking-tight">YOUR FAVORITES</h1>
                <div class="flex justify-center mt-3"><x-squiggle-underline width="w-56" /></div>
            </div>

            @if($favorites->isEmpty())
                <div class="text-center py-20 max-w-md mx-auto">
                    <img src="/img/doodles/opendoodles/Illustrations/chilling.svg" alt="" class="w-48 mx-auto opacity-80" aria-hidden="true">
                    <p class="font-doodle text-3xl text-espresso/70 mt-6">no favorites yet</p>
                    <p class="font-sans text-espresso/60 mt-2">Tap the heart on any recipe to save it here</p>
                    <a href="{{ url('/explore') }}" class="mt-6 inline-block font-display font-bold uppercase tracking-wide bg-tomato text-cream px-6 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                        Find recipes →
                    </a>
                </div>
            @else
                <p class="font-doodle text-xl text-espresso/70 mb-6 text-center">{{ $favorites->total() }} saved recipes</p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($favorites as $i => $r)
                        <x-recipe-card :recipe="$r" :tilt="['-2','0','2','1','-1','0'][$i % 6]" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $favorites->links() }}</div>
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
