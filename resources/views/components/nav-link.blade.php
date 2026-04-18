@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-sc-primary text-sm font-sans font-semibold leading-5 text-sunset-coffee uppercase tracking-widest focus:outline-none focus:border-sc-primary-dark lux-transition'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-sans font-medium leading-5 text-gray-500 uppercase tracking-widest hover:text-sunset-coffee hover:border-sunset-sand focus:outline-none focus:text-sunset-coffee focus:border-sunset-sand lux-transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
