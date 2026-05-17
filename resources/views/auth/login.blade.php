<x-guest-layout>
    <header class="mb-6 text-center">
        <p class="font-doodle text-2xl text-tomato">welcome back, chef</p>
        <h1 class="font-display font-black text-4xl text-wine">LOG IN</h1>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@kitchen.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 cursor-pointer select-none ml-2">
            <input id="remember_me" type="checkbox" name="remember"
                   class="w-5 h-5 rounded border-2 border-ink text-tomato focus:ring-tomato">
            <span class="text-sm text-espresso">Remember me</span>
        </label>

        <div class="flex items-center justify-between gap-4 pt-2">
            @if (Route::has('password.request'))
                <a class="font-doodle text-lg text-espresso/70 hover:text-tomato" href="{{ route('password.request') }}">
                    forgot your password?
                </a>
            @endif

            <x-primary-button>Log in</x-primary-button>
        </div>

        <p class="text-center font-doodle text-lg text-espresso/70 pt-3">
            no account yet?
            <a href="{{ route('register') }}" class="text-tomato underline">sign up here</a>
        </p>
    </form>
</x-guest-layout>
