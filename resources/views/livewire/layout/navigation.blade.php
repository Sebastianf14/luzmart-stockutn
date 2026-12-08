<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/login', navigate: true);
    }
}; ?>

<div>
    <!-- Fondo oscuro en móvil -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 lg:hidden" style="display: none;"></div>

    <!-- Sidebar verde oscuro #066B21 -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        style="background-color: #066B21;"
        class="fixed inset-y-0 left-0 z-40 w-64 text-white flex flex-col transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:min-h-screen shadow-xl">

        <!-- Marca superior LuzMart -->
        <div class="h-16 flex items-center gap-3 px-5 border-b border-green-900/60">
            <img src="/images/luzmart.jpg" alt="LuzMart" class="h-9 w-9 rounded bg-white p-0.5 object-contain">
            <span class="font-extrabold text-xl tracking-tight">
                <span class="text-white">Luz</span><span style="color: #FF8A00;">Mart</span>
            </span>
        </div>

        @php
            $secciones = [
                'GENERAL' => [
                    ['route' => 'dashboard', 'label' => 'Inicio', 'can' => null, 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ],
                'OPERACIONES' => [
                    ['route' => 'productos', 'label' => 'Productos', 'can' => 'productos.ver', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['route' => 'inventario', 'label' => 'Inventario', 'can' => 'inventario.ver', 'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
                    ['route' => 'proveedores', 'label' => 'Proveedores', 'can' => 'proveedores.gestionar', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                    ['route' => 'compras', 'label' => 'Compras', 'can' => 'proveedores.gestionar', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['route' => 'ventas', 'label' => 'Ventas', 'can' => 'ventas.crear', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['route' => 'caja', 'label' => 'Caja', 'can' => 'caja.ver', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['route' => 'retornables', 'label' => 'Retornables', 'can' => 'inventario.ver', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ],
                'SUPERVISIÓN' => [
                    ['route' => 'reportes', 'label' => 'Reportes', 'can' => 'reportes.ver', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['route' => 'auditoria', 'label' => 'Auditoría', 'can' => 'auditoria.ver', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'usuarios', 'label' => 'Usuarios', 'can' => 'usuarios.gestionar', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                ],
            ];
        @endphp

        <!-- Navegación agrupada -->
        <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto">
            @foreach ($secciones as $titulo => $items)
                @php
                    $visibles = collect($items)->filter(fn ($i) => !$i['can'] || auth()->user()->can($i['can']));
                @endphp

                @if ($visibles->isNotEmpty())
                    <div>
                        <div class="px-3 mb-2 text-xs font-semibold tracking-wider text-green-200/80 uppercase">
                            {{ $titulo }}
                        </div>
                        <div class="space-y-1">
                            @foreach ($visibles as $item)
                                @php $activo = request()->routeIs($item['route']); @endphp
                                <a href="{{ route($item['route']) }}" wire:navigate
                                    style="{{ $activo ? 'background-color: #FF8A00; color: #1F2937;' : 'color: #FFFFFF;' }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition hover:opacity-90">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                                    </svg>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </nav>

        <!-- Pie de barra lateral: Perfil y Cerrar Sesión -->
        <div class="p-3 border-t border-green-900/60 space-y-1">
            <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-green-100 hover:bg-green-900/40">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Mi Perfil</span>
            </a>
            <button type="button" wire:click="logout" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-amber-200 hover:bg-green-900/40 cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Cerrar Sesión</span>
            </button>
        </div>
    </aside>
</div>
