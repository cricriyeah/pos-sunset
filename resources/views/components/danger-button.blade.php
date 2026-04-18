<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2 bg-sunset-brick border border-transparent rounded-lg font-sans font-semibold text-xs text-white uppercase tracking-[0.2em] hover:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 lux-transition']) }}>
    {{ $slot }}
</button>
