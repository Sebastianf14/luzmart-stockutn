<div class="space-y-6" style="color: #1F2937;">
    @if (session()->has('mensaje'))
        <div class="p-3 rounded text-sm font-medium text-white" style="background-color: #22C55E;">
            {{ session('mensaje') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded text-sm font-medium text-white" style="background-color: #EF4444;">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-lg shadow border-l-4" style="border-color: #0B8F2D;">
            <div class="text-xs uppercase" style="color: #6B7280;">Total Vendido Hoy</div>
            <div class="text-2xl font-bold mt-1" style="color: #1F2937;">${{ number_format($totalVendidoHoy, 2) }}</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow border-l-4" style="border-color: #FF8A00;">
            <div class="text-xs uppercase" style="color: #6B7280;">Ventas Realizadas Hoy</div>
            <div class="text-2xl font-bold mt-1" style="color: #1F2937;">{{ $ventasHoy->count() }}</div>
        </div>
        @if ($puedeVerGanancia)
            <div class="bg-white p-4 rounded-lg shadow border-l-4" style="border-color: #066B21;">
                <div class="text-xs uppercase" style="color: #6B7280;">Ganancia Bruta Hoy (Propietaria)</div>
                <div class="text-2xl font-bold mt-1" style="color: #0B8F2D;">${{ number_format($gananciaHoy, 2) }}</div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white p-5 rounded-lg shadow space-y-4">
            <h3 class="font-semibold" style="color: #066B21;">1. Seleccionar Productos</h3>
            <input type="text" wire:model.live.debounce.250ms="buscar"
                placeholder="Buscar producto por nombre, SKU o código..."
                class="w-full border-gray-300 rounded-md shadow-sm text-sm">

            <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                @foreach ($productos as $prod)
                    @php $stock = $prod->existencias->sum('cantidad'); @endphp
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-medium text-sm" style="color: #1F2937;">{{ $prod->nombre }}</div>
                            <div class="text-xs" style="color: #6B7280;">
                                {{ $prod->sku }} · Stock disponible:
                                <span class="font-semibold" style="color: {{ $stock <= $prod->stock_minimo ? '#EF4444' : '#0B8F2D' }};">
                                    {{ number_format($stock, 0) }} u.
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-sm" style="color: #1F2937;">${{ number_format((float) $prod->precio_venta, 2) }}</span>
                            <button type="button" wire:click="agregarProducto({{ $prod->id }})"
                                @disabled($stock <= 0)
                                style="background-color: #FF8A00; color: #FFFFFF;"
                                class="px-3 py-1.5 text-xs font-semibold rounded shadow-sm hover:opacity-90 disabled:opacity-40 cursor-pointer">
                                + Agregar
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-white p-5 rounded-lg shadow space-y-4">
            <h3 class="font-semibold" style="color: #066B21;">2. Carrito y Registro de Venta</h3>

            @if (empty($carrito))
                <p class="text-sm py-6 text-center" style="color: #6B7280;">Agrega productos desde la lista para iniciar la venta.</p>
            @else
                <div class="divide-y divide-gray-200 text-sm">
                    @foreach ($carrito as $id => $item)
                        <div class="py-2 flex justify-between items-center">
                            <div>
                                <div class="font-medium" style="color: #1F2937;">{{ $item['nombre'] }}</div>
                                <div class="text-xs" style="color: #6B7280;">{{ $item['cantidad'] }} x ${{ number_format($item['precio'], 2) }}</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-semibold">${{ number_format($item['cantidad'] * $item['precio'], 2) }}</span>
                                <button type="button" wire:click="quitarItem({{ $id }})" style="color: #EF4444;" class="hover:underline text-xs font-medium cursor-pointer">Quitar</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-3 space-y-3">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total a Cobrar:</span>
                        <span style="color: #0B8F2D;">${{ number_format($this->total, 2) }}</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium" style="color: #6B7280;">Método de Pago</label>
                        <select wire:model="metodo_pago" class="mt-1 w-full border-gray-300 rounded-md text-sm">
                            <option value="EFECTIVO">Efectivo</option>
                            <option value="TRANSFERENCIA">Transferencia / Deuna</option>
                        </select>
                    </div>

                    <button type="button" wire:click="confirmarVenta"
                        style="background-color: #0B8F2D; color: #FFFFFF;"
                        class="w-full py-2.5 font-semibold text-sm rounded-md shadow hover:opacity-95 cursor-pointer">
                        Confirmar Venta (Restar Stock)
                    </button>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white p-5 rounded-lg shadow">
        <h3 class="font-semibold mb-3" style="color: #066B21;">Ventas Registradas Hoy</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead style="background-color: #F8FAFC;">
                    <tr>
                        <th class="px-4 py-2 text-left" style="color: #6B7280;">#</th>
                        <th class="px-4 py-2 text-left" style="color: #6B7280;">Hora</th>
                        <th class="px-4 py-2 text-left" style="color: #6B7280;">Vendedora</th>
                        <th class="px-4 py-2 text-left" style="color: #6B7280;">Productos Vendidos</th>
                        <th class="px-4 py-2 text-left" style="color: #6B7280;">Pago</th>
                        <th class="px-4 py-2 text-right" style="color: #6B7280;">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($ventasHoy as $v)
                        <tr>
                            <td class="px-4 py-2 font-mono text-xs">{{ $v->id }}</td>
                            <td class="px-4 py-2" style="color: #6B7280;">{{ $v->created_at->format('H:i') }}</td>
                            <td class="px-4 py-2">{{ $v->usuario->name }}</td>
                            <td class="px-4 py-2 text-xs">
                                {{ $v->detalles->map(fn ($d) => number_format((float)$d->cantidad, 0) . 'x ' . $d->producto->nombre)->join(', ') }}
                            </td>
                            <td class="px-4 py-2 text-xs">{{ $v->metodo_pago }}</td>
                            <td class="px-4 py-2 text-right font-bold" style="color: #0B8F2D;">${{ number_format((float) $v->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-3 text-center" style="color: #6B7280;">Aún no hay ventas registradas hoy.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
