@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-sans font-semibold text-xs text-sunset-coffee uppercase tracking-widest']) }}>
    {{ $value ?? $slot }}
</label>
