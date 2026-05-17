<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — boot check</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">
    <div class="relative z-10 min-h-screen flex flex-col items-center justify-center p-8 text-center">
        <p class="font-doodle text-4xl text-tomato">welcome to</p>
        <h1 class="font-display font-black text-[14vw] sm:text-[10vw] leading-[0.85] tracking-tight text-wine">
            COOK<br>BOOK
        </h1>
        <p class="font-doodle text-3xl text-espresso mt-4">Phase 1 chassis is live</p>

        <div class="mt-12 flex flex-wrap gap-3 justify-center">
            <span class="inline-block px-3.5 py-2 rounded-lg border-2 font-chip text-sm font-bold uppercase tracking-[0.08em] bg-mustard text-ink border-cocoa">Cream paper</span>
            <span class="inline-block px-3.5 py-2 rounded-lg border-2 font-chip text-sm font-bold uppercase tracking-[0.08em] bg-sage text-cream border-olive">Fonts loaded</span>
            <span class="inline-block px-3.5 py-2 rounded-lg border-2 font-chip text-sm font-bold uppercase tracking-[0.08em] bg-tomato text-cream border-wine">Tailwind tokens</span>
        </div>

        <div class="mt-8 flex gap-4">
            @auth
                <a href="{{ url('/dashboard') }}" class="font-display font-bold uppercase tracking-wide bg-tomato text-cream px-7 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all duration-200">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="font-display font-bold uppercase tracking-wide bg-tomato text-cream px-7 py-3 rounded-full shadow-paper-sm hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all duration-200">Log in</a>
                <a href="{{ route('register') }}" class="font-display font-bold uppercase tracking-wide border-2 border-ink text-ink px-7 py-3 rounded-full hover:bg-mustard transition-colors duration-200">Register</a>
            @endauth
        </div>

        <p class="font-doodle text-xl text-espresso mt-16">running on Laravel {{ app()->version() }}</p>
    </div>
</body>
</html>
