<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CookBook') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">
        <div class="relative z-10 min-h-screen flex flex-col items-center pt-12 px-6 pb-12">

            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="/img/mascotCOOKBOOK.png" alt="CookBook" class="h-14 w-14 rounded-full ring-2 ring-ink transition-transform group-hover:rotate-6">
                <span class="font-display font-black text-3xl text-wine">CookBook</span>
            </a>

            <div class="w-full max-w-md mt-10 bg-ivory border-2 border-ink rounded-2xl shadow-paper p-8 sm:p-10"
                 style="transform: rotate(-0.5deg);">
                {{ $slot }}
            </div>

            <a href="{{ url('/') }}" class="font-doodle text-xl text-espresso/60 hover:text-tomato mt-6">
                ← back to landing
            </a>
        </div>
    </body>
</html>
