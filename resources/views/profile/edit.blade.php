<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profile · CookBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen relative paper-grain">

    <x-floating-nav />

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-3xl mx-auto">

            <div class="text-center mb-10">
                <div class="inline-block bg-ivory border-2 border-ink rounded-2xl shadow-paper p-4"
                     style="transform: rotate(-3deg);">
                    <img src="/img/mascotCOOKBOOK.png" alt="" class="w-28 h-28 rounded-full ring-2 ring-ink" aria-hidden="true">
                </div>
                <p class="font-doodle text-3xl text-tomato mt-4">your kitchen identity</p>
                <h1 class="font-display font-black text-5xl text-wine tracking-tight">YOUR PROFILE</h1>
            </div>

            <div class="space-y-6">

                <section class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6 sm:p-8">
                    <h2 class="font-display font-bold text-2xl text-wine mb-4">Account</h2>
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6 sm:p-8">
                    <h2 class="font-display font-bold text-2xl text-wine mb-4">Cooking preferences</h2>
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                        @csrf
                        @method('patch')

                        <div>
                            <x-input-label value="Dietary preference" />
                            <div class="flex flex-wrap gap-2 mt-2">
                                @php $current = old('dietary_preference', auth()->user()->dietary_preference); @endphp
                                @foreach(['vegetarian','vegan','high-protein','low-cal','gluten-free','none'] as $pref)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="dietary_preference" value="{{ $pref }}" class="hidden peer"
                                               {{ $current === $pref ? 'checked' : '' }}>
                                        <span class="inline-block px-4 py-2 rounded-lg border-2 font-chip text-xs font-bold uppercase tracking-[0.08em] transition-all
                                                     bg-cream text-ink border-ink hover:bg-mustard
                                                     peer-checked:bg-sage peer-checked:text-cream peer-checked:border-olive">
                                            {{ $pref }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <x-input-label for="favorite_cuisine" value="Favorite cuisine" />
                            <x-text-input id="favorite_cuisine" name="favorite_cuisine"
                                          :value="old('favorite_cuisine', auth()->user()->favorite_cuisine)"
                                          placeholder="Italian, Indian, Mexican…" />
                        </div>

                        <div>
                            <x-input-label value="Allergies (comma-separated)" />
                            <x-text-input name="allergies"
                                          :value="old('allergies', is_array(auth()->user()->allergies) ? implode(', ', auth()->user()->allergies) : '')"
                                          placeholder="peanuts, shellfish…" />
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>Save preferences</x-primary-button>
                        </div>
                    </form>
                </section>

                <section class="bg-ivory border-2 border-ink rounded-2xl shadow-paper p-6 sm:p-8">
                    <h2 class="font-display font-bold text-2xl text-wine mb-4">Change password</h2>
                    @include('profile.partials.update-password-form')
                </section>

                <section class="bg-wine/10 border-2 border-wine rounded-2xl p-6 sm:p-8">
                    <h2 class="font-display font-bold text-2xl text-wine mb-4">Danger zone</h2>
                    @include('profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </main>

    <footer class="bg-cocoa text-cream py-8 px-6 mt-12 -mb-px">
        <p class="text-xs text-cream/60 max-w-3xl mx-auto text-center">
            Food emoji by <a href="https://openmoji.org" class="underline hover:text-mustard">OpenMoji</a> · CC BY-SA 4.0
        </p>
    </footer>
</body>
</html>
