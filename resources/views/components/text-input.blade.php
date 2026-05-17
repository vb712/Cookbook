@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'w-full border-2 border-ink rounded-full px-5 py-3 bg-cream text-ink placeholder:text-espresso/40 focus:border-tomato focus:outline-none focus:ring-0 transition-colors font-sans'
]) }}>
