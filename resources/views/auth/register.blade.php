<x-guest-layout>
    <header class="mb-6 text-center">
        <p class="font-doodle text-2xl text-tomato">join the kitchen</p>
        <h1 class="font-display font-black text-4xl text-wine">SIGN UP</h1>
    </header>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="What should we call you?" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@kitchen.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="at least 8 characters" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="type it again" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="flex items-center justify-between gap-4 pt-2">
            <a class="font-doodle text-lg text-espresso/70 hover:text-tomato" href="{{ route('login') }}">
                already a member?
            </a>
            <x-primary-button>Sign up</x-primary-button>
        </div>
    </form>
</x-guest-layout>
