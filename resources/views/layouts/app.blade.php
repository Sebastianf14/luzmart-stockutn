<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>LuzMart — Sistema Administrativo</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="background-color: #F8FAFC; color: #1F2937;" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex">
            <!-- Barra lateral fija en escritorio -->
            <livewire:layout.navigation />

            <!-- Contenido principal -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Barra superior limpia -->
                <header class="bg-white border-b border-gray-200 h-14 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-1.5 rounded-md text-gray-600 hover:bg-gray-100">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        @if (isset($header))
                            <div>{{ $header }}</div>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-block text-xs px-2.5 py-1 rounded-full font-semibold" style="background-color: #FFA726; color: #1F2937;">
                            {{ auth()->user()->roles->pluck('nombre')->join(', ') ?: 'Usuario' }}
                        </span>
                        <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2 text-sm font-medium hover:opacity-80" style="color: #066B21;">
                            <span class="h-8 w-8 rounded-full flex items-center justify-center text-white font-bold text-xs" style="background-color: #0B8F2D;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                        </a>
                    </div>
                </header>

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
