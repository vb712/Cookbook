<button {{ $attributes->merge([
    'type'  => 'submit',
    'class' => 'inline-flex items-center justify-center font-display font-bold uppercase tracking-wide text-base px-7 py-3 rounded-full shadow-paper-sm transition-all duration-200 ease-bounce-soft hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none active:translate-x-[3px] active:translate-y-[3px] bg-tomato text-cream'
]) }}>
    {{ $slot }}
</button>
