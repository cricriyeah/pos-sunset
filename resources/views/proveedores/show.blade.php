<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-sans font-semibold text-xl text-sunset-coffee leading-tight tracking-[0.1em]">
                {{ $proveedor->nombre }}
            </h2>
            <a href="{{ route('proveedores') }}" wire:navigate class="text-xs font-bold text-sunset-coffee/40 hover:text-sc-primary flex items-center gap-2 lux-transition uppercase tracking-widest">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 7-7"/></svg>
                Volver a la lista
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:proveedores.show :proveedor="$proveedor" />
        </div>
    </div>
</x-app-layout>
