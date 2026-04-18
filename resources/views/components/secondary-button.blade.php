<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-2 bg-white border border-sunset-coffee/20 rounded-lg font-sans font-semibold text-xs text-page-text uppercase tracking-[0.2em] shadow-sutil hover:bg-sunset-coffee/5 focus:outline-none focus:ring-2 focus:ring-sc-primary focus:ring-offset-2 disabled:opacity-25 lux-transition']) }}>
    {{ $slot }}
</button>
