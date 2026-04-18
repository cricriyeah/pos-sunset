<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2 bg-sc-primary border border-transparent rounded-lg font-sans font-semibold text-xs text-white uppercase tracking-[0.2em] hover:bg-sc-primary-dark focus:bg-sc-primary-dark active:bg-sunset-brick focus:outline-none focus:ring-2 focus:ring-sc-primary focus:ring-offset-2 lux-transition']) }}>
    {{ $slot }}
</button>
