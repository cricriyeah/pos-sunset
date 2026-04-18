<x-app-layout>
    <x-slot name="header">
        <h2 class="font-sans font-semibold text-xl text-sunset-coffee leading-tight tracking-[0.1em]">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Clientes Card -->
                <a href="{{ route('clientes') }}" class="group block p-8 bg-white border border-sunset-coffee/10 rounded-xl shadow-sutil hover:shadow-md lux-transition overflow-hidden">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="p-4 bg-sunset-coffee/5 rounded-full text-sc-primary group-hover:scale-110 lux-transition border border-sunset-coffee/10">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-sans font-semibold text-sunset-coffee uppercase tracking-widest">Clientes</h3>
                            <p class="mt-2 text-sm text-gray-500 font-sans lowercase italic">Gestionar prospectos y cierres.</p>
                        </div>
                    </div>
                </a>

                <!-- Trabajadores Card -->
                <a href="{{ route('trabajadores') }}" class="group block p-8 bg-white border border-sunset-coffee/10 rounded-xl shadow-sutil hover:shadow-md lux-transition">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="p-4 bg-sunset-coffee/5 rounded-full text-sc-primary group-hover:scale-110 lux-transition border border-sunset-coffee/10">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 014.484-4.884c.731.026 1.402.32 1.916.822a.75.75 0 010 1.06l-2.4 2.4a.75.75 0 101.06 1.06l2.4-2.4a.75.75 0 011.06 0c.502.514.796 1.185.822 1.916z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-sans font-semibold text-sunset-coffee uppercase tracking-widest">Trabajadores</h3>
                            <p class="mt-2 text-sm text-gray-500 font-sans lowercase italic">Control de candidatos y oficios.</p>
                        </div>
                    </div>
                </a>

                <!-- Vendedores Card -->
                <a href="{{ route('vendedores') }}" class="group block p-8 bg-white border border-sunset-coffee/10 rounded-xl shadow-sutil hover:shadow-md lux-transition">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="p-4 bg-sunset-coffee/5 rounded-full text-sc-primary group-hover:scale-110 lux-transition border border-sunset-coffee/10">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-sans font-semibold text-sunset-coffee uppercase tracking-widest">Vendedores</h3>
                            <p class="mt-2 text-sm text-gray-500 font-sans lowercase italic">Seguimiento de equipo de ventas.</p>
                        </div>
                    </div>
                </a>

                <!-- Proveedores Card -->
                <a href="{{ route('proveedores') }}" class="group block p-8 bg-white border border-sunset-coffee/10 rounded-xl shadow-sutil hover:shadow-md lux-transition">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="p-4 bg-sunset-coffee/5 rounded-full text-sc-primary group-hover:scale-110 lux-transition border border-sunset-coffee/10">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-sans font-semibold text-sunset-coffee uppercase tracking-widest">Proveedores</h3>
                            <p class="mt-2 text-sm text-gray-500 font-sans lowercase italic">Catálogo de proveedores y contactos.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
