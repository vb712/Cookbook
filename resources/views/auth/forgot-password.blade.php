<x-guest-layout>
    <header class="mb-5 text-center">
        <p class="font-doodle text-2xl text-tomato">forgot your password?</p>
        <h1 class="font-display font-black text-3xl text-wine">NO WORRIES</h1>
    </header>

    <p class="text-sm text-espresso/80 mb-5 text-center">
        Drop your email below. We'll send you a magic link to set a new password.
    </p>

    <x-auth-session-status class="mb-4 text-sage font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="you@kitchen.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="flex justify-end">
            <x-primary-button>Email reset link</x-primary-button>
        </div>
    </form>
</x-guest-layout>
