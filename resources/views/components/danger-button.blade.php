<button {{ $attributes->merge([
    'type'  => 'submit',
    'class' => 'inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full bg-wine text-cream shadow-paper-sm transition-all hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none'
]) }}>
    {{ $slot }}
</button>
