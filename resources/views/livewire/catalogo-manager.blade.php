<div class="space-y-4" style="color: #1F2937;">
    @if (session()->has('mensaje'))
        <div class="p-3 rounded text-sm font-medium text-white" style="background-color: #22C55E;">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row gap-3 justify-between">
        <div class="flex flex-col sm:flex-row gap-2 flex-1">
            <input type="text" wire:model.live.debounce.300ms="buscar"
                placeholder="Buscar por nombre, SKU o código de barras..."
                class="border-gray-300 rounded-md shadow-sm text-sm w-full sm:w-80">

            <select wire:model.live="categoriaFiltro" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>

        @if ($puedeGestionar)
            <button type="button" wire:click="abrirCrear"
                style="background-color: #0B8F2D; color: #FFFFFF;"
                class="px-4 py-2 text-sm font-semibold rounded-md shadow hover:opacity-90 cursor-pointer">
                + Nuevo Producto
            </button>
        @endif
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead style="background-color: #F8FAFC;">
                <tr>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">SKU</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Producto</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Categoría</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Presentación</th>
                    @if ($puedeVerPreciosCostos)
                        <th class="px-4 py-3 text-right font-medium" style="color: #6B7280;">Costo</th>
                    @endif
                    <th class="px-4 py-3 text-right font-medium" style="color: #6B7280;">Precio Venta</th>
                    <th class="px-4 py-3 text-center font-medium" style="color: #6B7280;">Stock Total</th>
                    <th class="px-4 py-3 text-center font-medium" style="color: #6B7280;">Vencimiento</th>
                    <th class="px-4 py-3 text-center font-medium" style="color: #6B7280;">Estado</th>
                    @if ($puedeGestionar)
                        <th class="px-4 py-3 text-right font-medium" style="color: #6B7280;">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($productos as $prod)
                    @php
                        $stock = $prod->existencias->sum('cantidad');
                        $vencimiento = $prod->existencias->whereNotNull('fecha_caducidad')->min('fecha_caducidad');
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2.5 font-mono text-xs">{{ $prod->sku }}</td>
                        <td class="px-4 py-2.5 font-medium">
                            {{ $prod->nombre }}
                            <div class="text-xs" style="color: #6B7280;">{{ $prod->codigo_barras }}</div>
                        </td>
                        <td class="px-4 py-2.5" style="color: #6B7280;">{{ $prod->categoria->nombre }}</td>
                        <td class="px-4 py-2.5" style="color: #6B7280;">{{ $prod->presentacion }}</td>
                        @if ($puedeVerPreciosCostos)
                            <td class="px-4 py-2.5 text-right" style="color: #6B7280;">
                                ${{ number_format((float) $prod->costo_unitario, 2) }}
                            </td>
                        @endif
                        <td class="px-4 py-2.5 text-right font-semibold" style="color: #0B8F2D;">
                            ${{ number_format((float) $prod->precio_venta, 2) }}
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $stock <= $prod->stock_minimo ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ number_format($stock, 0) }} u.
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-center text-xs" style="color: #6B7280;">
                            {{ $vencimiento ? \Carbon\Carbon::parse($vencimiento)->format('d/m/Y') : 'Sin fecha' }}
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <span class="px-2 py-0.5 rounded text-xs {{ $prod->activo ? 'bg-blue-100 text-blue-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $prod->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        @if ($puedeGestionar)
                            <td class="px-4 py-2.5 text-right">
                                <button type="button" wire:click="abrirEditar({{ $prod->id }})"
                                    style="background-color: #FF8A00; color: #FFFFFF;"
                                    class="px-2.5 py-1 rounded text-xs font-medium hover:opacity-90 cursor-pointer">
                                    Editar
                                </button>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $productos->links() }}</div>

    @if ($mostrarModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50 overflow-y-auto">
            <div class="bg-white rounded-lg max-w-xl w-full p-6 space-y-4 shadow-xl my-8">
                <h3 class="text-lg font-bold" style="color: #066B21;">
                    {{ $productoId ? 'Editar Producto' : 'Nuevo Producto' }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <label class="block font-medium">SKU (Automático)</label>
                        <input type="text" wire:model="sku" readonly class="mt-1 w-full border-gray-300 bg-gray-100 text-gray-600 rounded-md cursor-not-allowed">
                        @error('sku') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Código de Barras</label>
                        <input type="text" wire:model="codigo_barras" placeholder="7861000..." class="mt-1 w-full border-gray-300 rounded-md">
                        @error('codigo_barras') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-medium">Nombre del Producto *</label>
                        <input type="text" wire:model="nombre" placeholder="Ej. Yogur Natural 1L" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('nombre') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Categoría *</label>
                        <select wire:model="categoria_id" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">Seleccione...</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Proveedor</label>
                        <select wire:model="proveedor_id" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">Sin proveedor asignado</option>
                            @foreach ($proveedores as $prov)
                                <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium">Presentación *</label>
                        <input type="text" wire:model="presentacion" placeholder="Unidad, Funda 1kg, Botella..." class="mt-1 w-full border-gray-300 rounded-md">
                        @error('presentacion') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Fecha de Vencimiento</label>
                        <input type="date" wire:model="fecha_caducidad" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('fecha_caducidad') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if ($puedeVerPreciosCostos)
                        <div>
                            <label class="block font-medium">Costo Unitario ($)</label>
                            <input type="number" step="0.0001" wire:model="costo_unitario" placeholder="0.00" class="mt-1 w-full border-gray-300 rounded-md">
                            @error('costo_unitario') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium">Precio Venta ($) *</label>
                            <input type="number" step="0.01" wire:model="precio_venta" placeholder="0.00" class="mt-1 w-full border-gray-300 rounded-md">
                            @error('precio_venta') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div class="sm:col-span-2 p-2 bg-amber-50 text-amber-800 text-xs rounded border border-amber-200">
                            Solo la Propietaria tiene permiso para ver costos o modificar precios de venta.
                        </div>
                    @endif

                    <div>
                        <label class="block font-medium">Stock {{ $productoId ? 'Actual' : 'Inicial' }} *</label>
                        <input type="number" wire:model="stock_inicial" min="0" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('stock_inicial') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Stock Mínimo (Alerta) *</label>
                        <input type="number" wire:model="stock_minimo" min="0" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('stock_minimo') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Ubicación en Tienda *</label>
                        <select wire:model="ubicacion" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="ESTANTE">Estante (Exhibición)</option>
                            <option value="BODEGA">Bodega</option>
                        </select>
                    </div>
                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center">
                            <input type="checkbox" wire:model="activo" class="rounded border-gray-300 text-green-600">
                            <span class="ml-2">Producto Activo</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button type="button" wire:click="$set('mostrarModal', false)" class="px-4 py-2 text-sm bg-gray-100 rounded-md cursor-pointer">Cancelar</button>
                    <button type="button" wire:click="guardar" style="background-color: #0B8F2D; color: #FFFFFF;" class="px-4 py-2 text-sm font-semibold rounded-md cursor-pointer">Guardar</button>
                </div>
            </div>
        </div>
    @endif
</div>
