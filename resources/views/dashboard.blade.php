<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1F2937;">
            ¡Bienvenido a <span style="color: #0B8F2D;">Luz</span><span style="color: #FF8A00;">Mart</span>! — Panel Principal
        </h2>
    </x-slot>

    @php
        $totalProductos = \App\Models\Producto::where('activo', true)->count();
        $ventasHoy = \App\Models\Venta::whereDate('created_at', today())->count();
        $productosBajoStock = \App\Models\Producto::with('existencias')->where('activo', true)->get()
            ->filter(fn ($p) => $p->existencias->sum('cantidad') <= $p->stock_minimo);
        $totalUsuarios = \App\Models\User::where('activo', true)->count();
    @endphp

    <div class="py-8" style="background-color: #F8FAFC;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-lg shadow border-l-4" style="border-color: #0B8F2D;">
                    <div class="text-sm" style="color: #6B7280;">Productos Activos</div>
                    <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">{{ $totalProductos }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow border-l-4" style="border-color: #FF8A00;">
                    <div class="text-sm" style="color: #6B7280;">Ventas Hoy</div>
                    <div class="text-2xl font-bold mt-1" style="color: #FF8A00;">{{ $ventasHoy }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow border-l-4" style="border-color: #EF4444;">
                    <div class="text-sm" style="color: #6B7280;">Alertas Stock Mínimo</div>
                    <div class="text-2xl font-bold mt-1" style="color: #EF4444;">{{ $productosBajoStock->count() }}</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow border-l-4" style="border-color: #066B21;">
                    <div class="text-sm" style="color: #6B7280;">Usuarios Activos</div>
                    <div class="text-2xl font-bold mt-1" style="color: #1F2937;">{{ $totalUsuarios }}</div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-semibold mb-3" style="color: #066B21;">Productos con Stock Mínimo o Crítico</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead style="background-color: #F8FAFC;">
                            <tr>
                                <th class="px-4 py-2 text-left" style="color: #6B7280;">SKU</th>
                                <th class="px-4 py-2 text-left" style="color: #6B7280;">Producto</th>
                                <th class="px-4 py-2 text-center" style="color: #6B7280;">Stock Actual</th>
                                <th class="px-4 py-2 text-center" style="color: #6B7280;">Mínimo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($productosBajoStock->take(8) as $p)
                                <tr>
                                    <td class="px-4 py-2 font-mono text-xs">{{ $p->sku }}</td>
                                    <td class="px-4 py-2">{{ $p->nombre }}</td>
                                    <td class="px-4 py-2 text-center font-bold" style="color: #EF4444;">{{ number_format($p->existencias->sum('cantidad'), 0) }}</td>
                                    <td class="px-4 py-2 text-center" style="color: #6B7280;">{{ $p->stock_minimo }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-3 text-center" style="color: #6B7280;">Sin alertas de stock.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
