<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg leading-tight" style="color: #1F2937;">
            Panel Principal
        </h2>
    </x-slot>

    @php
        $esPropietaria = auth()->user()->tienePermiso('precios.editar');
        $ventasHoyCol = \App\Models\Venta::whereDate('created_at', today())->get();
        $ingresosHoy = $ventasHoyCol->sum('total');
        $cantidadVentasHoy = $ventasHoyCol->count();
        $gananciaBrutaHoy = $ingresosHoy - $ventasHoyCol->sum('costo_total');

        $productosActivos = \App\Models\Producto::with('existencias')->where('activo', true)->get();
        $totalProductos = $productosActivos->count();
        $productosBajoStock = $productosActivos->filter(fn ($p) => $p->existencias->sum('cantidad') <= $p->stock_minimo);
        $proximosCaducar = \App\Models\Existencia::whereNotNull('fecha_caducidad')
            ->whereDate('fecha_caducidad', '<=', now()->addDays(15))
            ->count();

        $ventasRecientes = \App\Models\Venta::with('usuario', 'detalles.producto')->latest()->take(6)->get();
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Saludo contextual por rol -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold" style="color: #1F2937;">
                        {{ $esPropietaria ? '¡Bienvenida, propietaria!' : '¡Bienvenida a LuzMart!' }}
                    </h1>
                    <p class="text-sm" style="color: #6B7280;">Sucursal Caluquí · {{ now()->format('d/m/Y') }}</p>
                </div>
            </div>

            <!-- Tarjetas KPI principales (6 indicadores para Propietaria, 4 operativos para Vendedora) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium" style="color: #6B7280;">Ingresos por ventas (Hoy)</div>
                        <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">${{ number_format($ingresosHoy, 2) }}</div>
                    </div>
                    <span class="text-xl font-bold" style="color: #0B8F2D;">$</span>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium" style="color: #6B7280;">Ventas realizadas (Hoy)</div>
                        <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">{{ $cantidadVentasHoy }}</div>
                    </div>
                    <svg class="h-6 w-6" style="color: #0B8F2D;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>

                @if ($esPropietaria)
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium" style="color: #6B7280;">Ganancia bruta (Hoy)</div>
                            <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">${{ number_format($gananciaBrutaHoy, 2) }}</div>
                        </div>
                        <svg class="h-6 w-6" style="color: #0B8F2D;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                @endif

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium" style="color: #6B7280;">Productos activos</div>
                        <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">{{ $totalProductos }}</div>
                    </div>
                    <svg class="h-6 w-6" style="color: #0B8F2D;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium" style="color: #6B7280;">Stock bajo (Alerta)</div>
                        <div class="text-2xl font-bold mt-1" style="color: #FF8A00;">{{ $productosBajoStock->count() }}</div>
                    </div>
                    <svg class="h-6 w-6" style="color: #FF8A00;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium" style="color: #6B7280;">Próximos a caducar (15 días)</div>
                        <div class="text-2xl font-bold mt-1" style="color: #EF4444;">{{ $proximosCaducar }}</div>
                    </div>
                    <svg class="h-6 w-6" style="color: #EF4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>

            <!-- Comportamiento de ventas recientes y Alertas -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="font-bold text-base mb-3" style="color: #1F2937;">Comportamiento de ventas (Recientes)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead style="background-color: #F8FAFC;">
                                <tr>
                                    <th class="px-3 py-2 text-left" style="color: #6B7280;">Hora</th>
                                    <th class="px-3 py-2 text-left" style="color: #6B7280;">Detalle</th>
                                    <th class="px-3 py-2 text-right" style="color: #6B7280;">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($ventasRecientes as $v)
                                    <tr>
                                        <td class="px-3 py-2 text-xs" style="color: #6B7280;">{{ $v->created_at->format('H:i') }}</td>
                                        <td class="px-3 py-2 text-xs">
                                            {{ $v->detalles->map(fn ($d) => number_format((float)$d->cantidad, 0) . 'x ' . $d->producto->nombre)->join(', ') }}
                                        </td>
                                        <td class="px-3 py-2 text-right font-bold" style="color: #0B8F2D;">${{ number_format((float)$v->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-3 py-4 text-center text-xs" style="color: #6B7280;">Aún no hay ventas registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="font-bold text-base mb-3" style="color: #1F2937;">Productos con Stock Mínimo o Crítico</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead style="background-color: #F8FAFC;">
                                <tr>
                                    <th class="px-3 py-2 text-left" style="color: #6B7280;">SKU</th>
                                    <th class="px-3 py-2 text-left" style="color: #6B7280;">Producto</th>
                                    <th class="px-3 py-2 text-center" style="color: #6B7280;">Actual</th>
                                    <th class="px-3 py-2 text-center" style="color: #6B7280;">Mínimo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($productosBajoStock->take(6) as $p)
                                    <tr>
                                        <td class="px-3 py-2 font-mono text-xs">{{ $p->sku }}</td>
                                        <td class="px-3 py-2 text-xs font-medium">{{ $p->nombre }}</td>
                                        <td class="px-3 py-2 text-center font-bold" style="color: #EF4444;">{{ number_format($p->existencias->sum('cantidad'), 0) }}</td>
                                        <td class="px-3 py-2 text-center text-xs" style="color: #6B7280;">{{ $p->stock_minimo }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-3 py-4 text-center text-xs" style="color: #6B7280;">Sin alertas de stock bajo.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
