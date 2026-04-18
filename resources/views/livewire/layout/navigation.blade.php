<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<aside 
    id="sidebar" 
    class="relative h-screen bg-sunset-coffee border-r border-white/5 flex flex-col lux-transition z-30 shadow-2xl"
    :class="sidebarExpanded ? 'w-64' : 'w-20'"
>
    <!-- Header / Logo -->
    <div class="h-16 flex items-center border-b border-white/5 overflow-hidden transition-all duration-300" :class="sidebarExpanded ? 'px-4' : 'justify-center'">
        <div class="flex items-center space-x-3 min-w-max">
            <x-application-logo class="h-8 w-auto flex-shrink-0 brightness-0 invert" />
            <span x-show="sidebarExpanded" x-transition.opacity class="text-xs font-semibold tracking-[0.3em] text-white whitespace-nowrap">
                SUNSET POS
            </span>
        </div>
    </div>

    <!-- Toggle Button (Desktop) -->
    <button 
        @click="sidebarExpanded = !sidebarExpanded" 
        class="absolute -right-3 top-20 bg-sunset-coffee border border-white/10 rounded-full p-1 text-white/40 hover:text-white hover:bg-white/10 shadow-lg z-40 hidden md:block lux-transition"
    >
        <svg class="h-4 w-4 transform lux-transition" :class="sidebarExpanded ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
            {{ __('Dashboard') }}
        </x-sidebar-link>

        <!-- Clientes -->
        <x-sidebar-link :href="route('clientes')" :active="request()->routeIs('clientes')" icon="users">
            {{ __('Clientes') }}
        </x-sidebar-link>

        <!-- Trabajadores -->
        <x-sidebar-link :href="route('trabajadores')" :active="request()->routeIs('trabajadores')" icon="construction">
            {{ __('Trabajadores') }}
        </x-sidebar-link>

        <!-- Vendedores -->
        <x-sidebar-link :href="route('vendedores')" :active="request()->routeIs('vendedores')" icon="currency-dollar">
            {{ __('Vendedores') }}
        </x-sidebar-link>

        <!-- Proveedores -->
        <x-sidebar-link :href="route('proveedores')" :active="request()->routeIs('proveedores')" icon="archive">
            {{ __('Proveedores') }}
        </x-sidebar-link>
    </nav>

    <!-- Profile section (Bottom) -->
    <div class="border-t border-white/5 p-4 bg-black/10">
        <div class="flex items-center" :class="sidebarExpanded ? 'space-x-4' : 'justify-center'">
            <div class="flex-shrink-0">
                <div class="h-8 w-8 rounded-full bg-white/10 flex items-center justify-center text-white font-semibold text-xs border border-white/10">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
            <div x-show="sidebarExpanded" x-transition.opacity class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white/90 truncate">
                    {{ auth()->user()->name }}
                </p>
                <button wire:click="logout" class="text-[10px] text-white/40 hover:text-white font-semibold uppercase tracking-widest lux-transition">
                    {{ __('Cerrar Sesión') }}
                </button>
            </div>
        </div>
    </div>
</aside>
