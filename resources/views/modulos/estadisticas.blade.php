<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg leading-tight" style="color: #1F2937;">
            Estadísticas y Rendimiento — Sucursal Caluquí
        </h2>
    </x-slot>

    @php
        use App\Models\Venta;
        use App\Models\VentaDetalle;
        use App\Models\Producto;
        use App\Models\Categoria;
        use Illuminate\Support\Facades\DB;

        // 1. Totales generales y del día
        $ventasHoy = Venta::whereDate('created_at', today())->get();
        $ingresosHoy = (float) $ventasHoy->sum('total');
        $costosHoy = (float) $ventasHoy->sum('costo_total');
        $gananciaHoy = $ingresosHoy - $costosHoy;
        $margenHoy = $ingresosHoy > 0 ? round(($gananciaHoy / $ingresosHoy) * 100, 1) : 0;

        $ventasTotales = Venta::all();
        $ingresosAcumulados = (float) $ventasTotales->sum('total');
        $gananciaAcumulada = $ingresosAcumulados - (float) $ventasTotales->sum('costo_total');
        $ticketPromedio = $ventasTotales->count() > 0 ? $ingresosAcumulados / $ventasTotales->count() : 0;

        // 2. Desglose por método de pago
        $totalEfectivo = (float) $ventasTotales->where('metodo_pago', 'EFECTIVO')->sum('total');
        $totalTransferencia = (float) $ventasTotales->where('metodo_pago', 'TRANSFERENCIA')->sum('total');
        $porcEfectivo = $ingresosAcumulados > 0 ? round(($totalEfectivo / $ingresosAcumulados) * 100) : 0;
        $porcTransferencia = $ingresosAcumulados > 0 ? 100 - $porcEfectivo : 0;

        // 3. Top 5 productos más vendidos
        $topProductos = VentaDetalle::select(
                'producto_id',
                DB::raw('SUM(cantidad) as unidades_vendidas'),
                DB::raw('SUM(subtotal) as total_recaudado')
            )
            ->with('producto')
            ->groupBy('producto_id')
            ->orderByDesc('unidades_vendidas')
            ->take(5)
            ->get();

        $maxUnidades = $topProductos->max('unidades_vendidas') ?: 1;

        // 4. Distribución de productos y valorización por categoría
        $categoriasStats = Categoria::with(['productos.existencias'])
            ->where('activo', true)
            ->get()
            ->map(function ($cat) {
                $stockTotal = $cat->productos->sum(fn ($p) => $p->existencias->sum('cantidad'));
                $valorVenta = $cat->productos->sum(fn ($p) => $p->existencias->sum('cantidad') * (float) $p->precio_venta);
                return [
                    'nombre' => $cat->nombre,
                    'productos' => $cat->productos->count(),
                    'stock' => $stockTotal,
                    'valor' => $valorVenta,
                ];
            })
            ->sortByDesc('valor')
            ->values();

        $maxValorCat = $categoriasStats->max('valor') ?: 1;
    @endphp

    <div class="py-6" style="color: #1F2937;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- KPIs Financieros y Operativos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 border-l-4" style="border-left-color: #0B8F2D;">
                    <div class="text-xs font-semibold uppercase" style="color: #6B7280;">Ingresos Acumulados</div>
                    <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">${{ number_format($ingresosAcumulados, 2) }}</div>
                    <div class="text-xs mt-1" style="color: #6B7280;">Hoy: ${{ number_format($ingresosHoy, 2) }}</div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 border-l-4" style="border-left-color: #066B21;">
                    <div class="text-xs font-semibold uppercase" style="color: #6B7280;">Ganancia Bruta Real</div>
                    <div class="text-2xl font-bold mt-1" style="color: #066B21;">${{ number_format($gananciaAcumulada, 2) }}</div>
                    <div class="text-xs mt-1" style="color: #0B8F2D;">Margen hoy: {{ $margenHoy }}% (${{ number_format($gananciaHoy, 2) }})</div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 border-l-4" style="border-left-color: #FF8A00;">
                    <div class="text-xs font-semibold uppercase" style="color: #6B7280;">Ticket Promedio</div>
                    <div class="text-2xl font-bold mt-1" style="color: #FF8A00;">${{ number_format($ticketPromedio, 2) }}</div>
                    <div class="text-xs mt-1" style="color: #6B7280;">En {{ $ventasTotales->count() }} transacciones</div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 border-l-4" style="border-left-color: #3B82F6;">
                    <div class="text-xs font-semibold uppercase" style="color: #6B7280;">Valor de Inventario</div>
                    <div class="text-2xl font-bold mt-1" style="color: #1F2937;">${{ number_format($categoriasStats->sum('valor'), 2) }}</div>
                    <div class="text-xs mt-1" style="color: #6B7280;">{{ number_format($categoriasStats->sum('stock'), 0) }} unidades en tienda</div>
                </div>
            </div>

            <!-- Gráficos de Barras Horizontales (Top Productos + Métodos de Pago) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Top 5 Productos Más Vendidos (7 columnas) -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-base" style="color: #066B21;">Top 5 Productos Más Vendidos</h3>
                        <span class="text-xs px-2 py-0.5 rounded bg-green-50 font-medium" style="color: #0B8F2D;">Por unidades</span>
                    </div>

                    @if ($topProductos->isEmpty())
                        <div class="py-10 text-center text-sm" style="color: #6B7280;">
                            Registra al menos una venta en el módulo <strong>Ventas</strong> para visualizar el ranking en tiempo real.
                        </div>
                    @else
                        <div class="space-y-4 pt-1">
                            @foreach ($topProductos as $item)
                                @php
                                    $ancho = round(((float) $item->unidades_vendidas / $maxUnidades) * 100);
                                @endphp
                                <div class="space-y-1">
                                    <div class="flex justify-between text-sm">
                                        <span class="font-medium">{{ $item->producto->nombre ?? 'Producto' }}</span>
                                        <span class="font-bold" style="color: #0B8F2D;">
                                            {{ number_format((float) $item->unidades_vendidas, 0) }} u. (${{ number_format((float) $item->total_recaudado, 2) }})
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                                        <div class="h-3 rounded-full transition-all duration-300"
                                            style="width: {{ max($ancho, 6) }}%; background-color: #0B8F2D;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Ingresos por Método de Pago (5 columnas) -->
                <div class="lg:col-span-5 bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-bold text-base" style="color: #066B21;">Ingresos por Método de Pago</h3>
                        <p class="text-xs mt-0.5" style="color: #6B7280;">Distribución entre gaveta física y cuentas digitales</p>
                    </div>

                    <div class="space-y-4 my-auto">
                        <!-- Barra combinada -->
                        <div class="w-full h-5 bg-gray-100 rounded-full overflow-hidden flex">
                            @if ($ingresosAcumulados > 0)
                                <div style="width: {{ $porcEfectivo }}%; background-color: #0B8F2D;" title="Efectivo"></div>
                                <div style="width: {{ $porcTransferencia }}%; background-color: #FF8A00;" title="Transferencia / Deuna"></div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-3 rounded-lg border border-gray-200" style="background-color: #F8FAFC;">
                                <div class="flex items-center gap-2 text-xs font-semibold" style="color: #6B7280;">
                                    <span class="h-3 w-3 rounded-full inline-block" style="background-color: #0B8F2D;"></span>
                                    Efectivo ({{ $porcEfectivo }}%)
                                </div>
                                <div class="text-lg font-bold mt-1" style="color: #1F2937;">${{ number_format($totalEfectivo, 2) }}</div>
                            </div>

                            <div class="p-3 rounded-lg border border-gray-200" style="background-color: #F8FAFC;">
                                <div class="flex items-center gap-2 text-xs font-semibold" style="color: #6B7280;">
                                    <span class="h-3 w-3 rounded-full inline-block" style="background-color: #FF8A00;"></span>
                                    Transferencia ({{ $porcTransferencia }}%)
                                </div>
                                <div class="text-lg font-bold mt-1" style="color: #1F2937;">${{ number_format($totalTransferencia, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs pt-2 border-t border-gray-100" style="color: #6B7280;">
                        Datos calculados en tiempo real desde PostgreSQL.
                    </div>
                </div>
            </div>

            <!-- Valorización de Stock por Categoría -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                <h3 class="font-bold text-base" style="color: #066B21;">Capital Invertido y Stock por Categoría</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($categoriasStats as $cat)
                        @php $anchoCat = round(($cat['valor'] / $maxValorCat) * 100); @endphp
                        <div class="p-3 rounded-lg border border-gray-100" style="background-color: #F8FAFC;">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-semibold">{{ $cat['nombre'] }} <span class="text-xs font-normal" style="color: #6B7280;">({{ $cat['productos'] }} prod. · {{ number_format($cat['stock'], 0) }} u.)</span></span>
                                <span class="font-bold" style="color: #FF8A00;">${{ number_format($cat['valor'], 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full" style="width: {{ max($anchoCat, 5) }}%; background-color: #FF8A00;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
