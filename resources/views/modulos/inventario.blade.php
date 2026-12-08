<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventario por Ubicación (Bodega y Estante)</h2>
    </x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="p-3 bg-blue-50 border border-blue-200 text-blue-800 rounded text-sm">
            Consulta de existencias por ubicación (RF-INV-02). Los movimientos de Kardex y traslados transaccionales se activarán en R1.
        </div>
        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">SKU</th>
                        <th class="px-4 py-3 text-left">Producto</th>
                        <th class="px-4 py-3 text-center">Bodega</th>
                        <th class="px-4 py-3 text-center">Estante</th>
                        <th class="px-4 py-3 text-center">Total</th>
                        <th class="px-4 py-3 text-center">Próx. Caducidad</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach (\App\Models\Producto::with('existencias')->orderBy('sku')->paginate(20) as $prod)
                        @php
                            $bodega = $prod->existencias->where('ubicacion', 'BODEGA')->sum('cantidad');
                            $estante = $prod->existencias->where('ubicacion', 'ESTANTE')->sum('cantidad');
                            $cad = $prod->existencias->min('fecha_caducidad');
                        @endphp
                        <tr>
                            <td class="px-4 py-2 font-mono text-xs">{{ $prod->sku }}</td>
                            <td class="px-4 py-2 font-medium">{{ $prod->nombre }}</td>
                            <td class="px-4 py-2 text-center">{{ number_format($bodega, 0) }}</td>
                            <td class="px-4 py-2 text-center">{{ number_format($estante, 0) }}</td>
                            <td class="px-4 py-2 text-center font-bold">{{ number_format($bodega + $estante, 0) }}</td>
                            <td class="px-4 py-2 text-center text-gray-600">{{ $cad ?? 'N/D' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
