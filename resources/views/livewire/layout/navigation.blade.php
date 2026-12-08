<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" style="background-color: #066B21;" class="border-b border-green-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5 bg-white px-2.5 py-1 rounded-lg shadow-sm">
                    <img src="{{ asset('images/luzmart.png') }}" alt="LuzMart" class="h-9 w-9 object-contain">
                    <div class="leading-tight">
                        <span class="font-extrabold text-base" style="color: #0B8F2D;">Luz</span><span class="font-extrabold text-base" style="color: #FF8A00;">Mart</span>
                    </div>
                </a>

                <div class="hidden space-x-2 sm:ms-8 sm:flex">
                    @php
                        $links = [
                            ['route' => 'dashboard', 'label' => 'Inicio', 'can' => null],
                            ['route' => 'productos', 'label' => 'Productos', 'can' => 'productos.ver'],
                            ['route' => 'inventario', 'label' => 'Inventario', 'can' => 'inventario.ver'],
                            ['route' => 'proveedores', 'label' => 'Proveedores', 'can' => 'proveedores.gestionar'],
                            ['route' => 'ventas', 'label' => 'Ventas', 'can' => 'ventas.crear'],
                            ['route' => 'caja', 'label' => 'Caja', 'can' => 'caja.ver'],
                            ['route' => 'usuarios', 'label' => 'Usuarios', 'can' => 'usuarios.gestionar'],
                            ['route' => 'auditoria', 'label' => 'Auditoría', 'can' => 'auditoria.ver'],
                        ];
                    @endphp

                    @foreach ($links as $item)
                        @if (!$item['can'] || auth()->user()->can($item['can']))
                            @php $activo = request()->routeIs($item['route']); @endphp
                            <a href="{{ route($item['route']) }}" wire:navigate
                                style="{{ $activo ? 'background-color: #FF8A00; color: #FFFFFF;' : 'color: #FFFFFF;' }}"
                                class="px-3 py-2 rounded-md text-sm font-medium transition hover:opacity-90">
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="text-xs px-2.5 py-1 rounded font-semibold mr-3" style="background-color: #FFA726; color: #1F2937;">
                    {{ auth()->user()->roles->pluck('nombre')->join(', ') ?: 'Sin rol' }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-white hover:opacity-85 focus:outline-none">
                            <div>{{ auth()->user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>Perfil</x-dropdown-link>
                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>Cerrar Sesión</x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:opacity-80 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden px-3 pt-2 pb-3 space-y-1" style="background-color: #066B21;">
        @foreach ($links as $item)
            @if (!$item['can'] || auth()->user()->can($item['can']))
                @php $activo = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" wire:navigate
                    style="{{ $activo ? 'background-color: #FF8A00; color: #FFFFFF;' : 'color: #FFFFFF;' }}"
                    class="block px-3 py-2 rounded-md text-sm font-medium">
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
        <div class="pt-3 border-t border-green-800">
            <div class="px-3 text-sm font-medium text-white">{{ auth()->user()->name }}</div>
            <button wire:click="logout" class="mt-2 block w-full text-left px-3 py-2 text-sm text-amber-200">
                Cerrar Sesión
            </button>
        </div>
    </div>
</nav>
