<button {{ $attributes->merge([
    'type'  => 'button',
    'class' => 'inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full border-2 border-ink text-ink bg-transparent transition-colors duration-200 hover:bg-mustard hover:border-cocoa'
]) }}>
    {{ $slot }}
</button>
