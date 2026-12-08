<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Proveedores</h2>
    </x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Empresa / Proveedor</th>
                        <th class="px-4 py-3 text-left">RUC</th>
                        <th class="px-4 py-3 text-left">Contacto</th>
                        <th class="px-4 py-3 text-left">Teléfono</th>
                        <th class="px-4 py-3 text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach (\App\Models\Proveedor::all() as $prov)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $prov->nombre }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $prov->ruc }}</td>
                            <td class="px-4 py-3">{{ $prov->contacto }}</td>
                            <td class="px-4 py-3">{{ $prov->telefono }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs">Activo</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
