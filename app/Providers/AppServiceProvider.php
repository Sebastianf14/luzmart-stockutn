<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $permisos = [
            'dashboard.ver',
            'usuarios.gestionar',
            'productos.ver',
            'productos.gestionar',
            'precios.editar',
            'inventario.ver',
            'proveedores.gestionar',
            'ventas.crear',
            'caja.ver',
            'reportes.ver',
            'auditoria.ver',
        ];

        foreach ($permisos as $permiso) {
            Gate::define($permiso, function (User $user) use ($permiso) {
                return $user->activo && $user->tienePermiso($permiso);
            });
        }
    }
}
