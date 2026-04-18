@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-sunset-coffee/10 bg-white text-page-text focus:border-sc-primary focus:ring-sc-primary rounded-lg shadow-sutil lux-transition']) }}>
