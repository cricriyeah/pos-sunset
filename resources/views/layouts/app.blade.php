<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-page-bg text-page-text selection:bg-sc-primary selection:text-white">
        <div 
            x-data="{ sidebarExpanded: localStorage.getItem('sidebar-expanded') !== 'false' }" 
            x-init="$watch('sidebarExpanded', value => localStorage.setItem('sidebar-expanded', value))"
            class="flex h-screen overflow-hidden"
        >
            <livewire:layout.navigation />

            <div class="flex-1 flex flex-col overflow-y-auto overflow-x-hidden">
                <!-- Page Heading -->
                @if (isset($header))
                    <header class="bg-white border-b border-sunset-coffee/10 shadow-sutil sticky top-0 z-20">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center">
                            <button 
                                @click="sidebarExpanded = !sidebarExpanded" 
                                class="mr-4 p-2 rounded-lg text-sunset-coffee/40 hover:text-sc-primary hover:bg-sunset-coffee/5 md:hidden lux-transition"
                            >
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div class="flex-1">
                                {{ $header }}
                            </div>
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="p-6 md:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
