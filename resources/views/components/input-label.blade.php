@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-chip text-xs uppercase tracking-wider text-espresso/70 mb-2 ml-2']) }}>
    {{ $value ?? $slot }}
</label>
