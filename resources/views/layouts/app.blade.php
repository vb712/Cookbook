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
        <div class="relative z-10 min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="max-w-7xl mx-auto w-full px-6 py-8">
                    {{ $header }}
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="bg-cocoa text-cream mt-24 py-10 px-6">
                <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-3">
                        <img src="/img/mascotCOOKBOOK.png" alt="" aria-hidden="true" class="h-12 w-12 rounded-full">
                        <span class="font-display text-2xl">CookBook</span>
                    </div>
                    <p class="text-xs text-cream/60 max-w-md text-center sm:text-right">
                        Food emoji by <a href="https://openmoji.org" class="underline">OpenMoji</a> —
                        licensed under <a href="https://creativecommons.org/licenses/by-sa/4.0/" class="underline">CC BY-SA 4.0</a>.
                        Recipe data from <a href="https://themealdb.com" class="underline">TheMealDB</a>.
                    </p>
                </div>
            </footer>
        </div>
    </body>
</html>
