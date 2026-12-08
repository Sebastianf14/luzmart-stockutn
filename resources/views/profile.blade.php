<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1F2937;">
            Mi Perfil y Seguridad
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-l-4" style="border-color: #FF8A00;">
                <div class="max-w-xl space-y-2">
                    <h3 class="text-lg font-medium" style="color: #1F2937;">Estado y Baja de Cuenta</h3>
                    <p class="text-sm" style="color: #6B7280;">
                        Por políticas de integridad y auditoría de <strong>LuzMart</strong>, las cuentas de usuario no se eliminan permanentemente. Si necesitas suspender o desactivar un acceso, solicita al <strong>Administrador de Seguridad</strong> que cambie el estado de la cuenta a <em>Desactivado</em>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
