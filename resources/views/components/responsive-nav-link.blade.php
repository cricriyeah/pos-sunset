@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-sc-primary text-start text-base font-sans font-semibold text-sc-primary bg-sunset-sand focus:outline-none focus:text-sc-primary-dark focus:bg-sunset-sand focus:border-sc-primary-dark lux-transition'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-sans font-medium text-gray-600 hover:text-sunset-coffee hover:bg-sunset-sand hover:border-sunset-sand focus:outline-none focus:text-sunset-coffee focus:bg-sunset-sand focus:border-sunset-sand lux-transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
