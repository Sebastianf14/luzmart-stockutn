<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $titulo }}</h2>
    </x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-900 rounded shadow-sm">
            <div class="font-bold">Pantalla de Prototipo Académico (Etapa P)</div>
            <p class="text-sm mt-1">{{ $descripcion }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow space-y-4">
            <h3 class="font-semibold text-gray-800">Vista previa de flujo propuesto (TO-BE)</h3>
            <p class="text-sm text-gray-600">{{ $detalle }}</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div class="p-4 border rounded bg-gray-50">
                    <div class="text-xs text-gray-500 uppercase">Control Arquitectónico</div>
                    <div class="font-semibold text-sm mt-1">Transacción Atómica PostgreSQL</div>
                </div>
                <div class="p-4 border rounded bg-gray-50">
                    <div class="text-xs text-gray-500 uppercase">Seguridad</div>
                    <div class="font-semibold text-sm mt-1">Autorización RBAC en Servidor</div>
                </div>
                <div class="p-4 border rounded bg-gray-50">
                    <div class="text-xs text-gray-500 uppercase">Hito de Activación</div>
                    <div class="font-semibold text-sm mt-1">MVP R1 (Enero 2027)</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
