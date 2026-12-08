<div class="space-y-4">
    @if (session()->has('mensaje'))
        <div class="p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('mensaje') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 bg-red-100 text-red-800 rounded text-sm">{{ session('error') }}</div>
    @endif

    <div class="flex justify-end">
        <button wire:click="abrirCrear" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
            + Nuevo Usuario
        </button>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Nombre</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Correo</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Roles Asignados</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Estado</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($usuarios as $u)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $u->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            @foreach ($u->roles as $rol)
                                <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded text-xs mr-1">{{ $rol->nombre }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded text-xs {{ $u->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $u->activo ? 'Activo' : 'Desactivado' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <button wire:click="abrirEditar({{ $u->id }})" class="text-indigo-600 hover:underline text-xs font-medium">Editar</button>
                            <button wire:click="toggleActivo({{ $u->id }})" class="text-gray-600 hover:underline text-xs">
                                {{ $u->activo ? 'Desactivar' : 'Reactivar' }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($mostrarModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6 space-y-4">
                <h3 class="text-lg font-bold">{{ $usuarioId ? 'Editar Usuario' : 'Crear Usuario' }}</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="block font-medium">Nombre *</label>
                        <input type="text" wire:model="name" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Correo *</label>
                        <input type="email" wire:model="email" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('email') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Contraseña {{ $usuarioId ? '(dejar vacío para no cambiar)' : '*' }}</label>
                        <input type="password" wire:model="password" class="mt-1 w-full border-gray-300 rounded-md">
                        @error('password') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Roles *</label>
                        @foreach ($roles as $rol)
                            <label class="flex items-center space-x-2 mb-1">
                                <input type="checkbox" value="{{ $rol->id }}" wire:model="rolesSeleccionados" class="rounded border-gray-300">
                                <span>{{ $rol->nombre }}</span>
                            </label>
                        @endforeach
                        @error('rolesSeleccionados') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button wire:click="$set('mostrarModal', false)" class="px-4 py-2 text-sm bg-gray-100 rounded-md">Cancelar</button>
                    <button wire:click="guardar" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md">Guardar</button>
                </div>
            </div>
        </div>
    @endif
</div>
