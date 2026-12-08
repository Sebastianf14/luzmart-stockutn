<div class="space-y-4" style="color: #1F2937;">
    @if (session()->has('mensaje'))
        <div class="p-3 rounded text-sm font-medium text-white" style="background-color: #22C55E;">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row gap-3 justify-between">
        <input type="text" wire:model.live.debounce.250ms="buscar"
            placeholder="Buscar proveedor por nombre, RUC, celular o Gmail..."
            class="border-gray-300 rounded-md shadow-sm text-sm w-full sm:w-96">

        <button type="button" wire:click="abrirCrear"
            style="background-color: #0B8F2D; color: #FFFFFF;"
            class="px-4 py-2 text-sm font-semibold rounded-md shadow hover:opacity-90 cursor-pointer">
            + Nuevo Proveedor
        </button>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead style="background-color: #F8FAFC;">
                <tr>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Proveedor / RUC</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Celular</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Gmail / Correo</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Dirección</th>
                    <th class="px-4 py-3 text-left font-medium" style="color: #6B7280;">Descripción</th>
                    <th class="px-4 py-3 text-center font-medium" style="color: #6B7280;">Estado</th>
                    <th class="px-4 py-3 text-right font-medium" style="color: #6B7280;">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($proveedores as $prov)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $prov->nombre }}</div>
                            <div class="text-xs font-mono" style="color: #6B7280;">
                                {{ $prov->ruc ?: 'Sin RUC' }} {{ $prov->contacto ? '· ' . $prov->contacto : '' }}
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $prov->celular ?? $prov->telefono ?? 'N/D' }}</td>
                        <td class="px-4 py-3 text-xs" style="color: #3B82F6;">{{ $prov->email ?? 'N/D' }}</td>
                        <td class="px-4 py-3 text-xs" style="color: #6B7280;">{{ $prov->direccion ?? 'N/D' }}</td>
                        <td class="px-4 py-3 text-xs max-w-xs truncate" style="color: #6B7280;">{{ $prov->descripcion ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $prov->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $prov->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <button type="button" wire:click="abrirEditar({{ $prov->id }})"
                                style="background-color: #FF8A00; color: #FFFFFF;"
                                class="px-2.5 py-1 rounded text-xs font-medium hover:opacity-90 cursor-pointer">
                                Editar
                            </button>
                            <button type="button" wire:click="toggleActivo({{ $prov->id }})"
                                class="px-2.5 py-1 rounded text-xs font-medium border border-gray-300 hover:bg-gray-100 cursor-pointer">
                                {{ $prov->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-4 text-center" style="color: #6B7280;">No hay proveedores registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($mostrarModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg max-w-lg w-full p-6 space-y-4 shadow-xl">
                <h3 class="text-lg font-bold" style="color: #066B21;">
                    {{ $proveedorId ? 'Editar Proveedor' : 'Nuevo Proveedor' }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="sm:col-span-2">
                        <label class="block font-medium">Nombre / Empresa *</label>
                        <input type="text" wire:model="nombre" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('nombre') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">RUC</label>
                        <input type="text" wire:model="ruc" class="mt-1 w-full border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block font-medium">Persona de Contacto</label>
                        <input type="text" wire:model="contacto" class="mt-1 w-full border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block font-medium">Número de Celular *</label>
                        <input type="text" wire:model="celular" placeholder="0999999999" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('celular') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Gmail / Correo</label>
                        <input type="email" wire:model="email" placeholder="proveedor@gmail.com" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-medium">Dirección</label>
                        <input type="text" wire:model="direccion" placeholder="Sector, calle principal y secundaria" class="mt-1 w-full border-gray-300 rounded-md">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-medium">Descripción (Productos que surte, días de entrega)</label>
                        <textarea wire:model="descripcion" rows="2" class="mt-1 w-full border-gray-300 rounded-md"></textarea>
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
