<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    Route::view('productos', 'modulos.productos')
        ->middleware('can:productos.ver')
        ->name('productos');

    Route::view('inventario', 'modulos.inventario')
        ->middleware('can:inventario.ver')
        ->name('inventario');

    Route::view('proveedores', 'modulos.proveedores')
        ->middleware('can:proveedores.gestionar')
        ->name('proveedores');

    Route::view('ventas', 'modulos.ventas')
        ->middleware('can:ventas.crear')
        ->name('ventas');

    Route::view('usuarios', 'modulos.usuarios')
        ->middleware('can:usuarios.gestionar')
        ->name('usuarios');

    Route::view('compras', 'modulos.prototipo', [
        'titulo' => 'Compras a Proveedores',
        'descripcion' => 'Módulo identificado como prototipo en Etapa P. El ingreso de mercadería por lote y actualización de costo promedio opera en R1.',
        'detalle' => 'Permitirá registrar facturas de compra de proveedores de Caluquí e ingresar existencias directo a Bodega.',
    ])->middleware('can:proveedores.gestionar')->name('compras');

    Route::view('caja', 'modulos.prototipo', [
        'titulo' => 'Control de Caja Compartida',
        'descripcion' => 'Módulo identificado como prototipo en Etapa P. La apertura única y arqueo conciliable operan en R1.',
        'detalle' => 'Controlará una única apertura física activa en Caluquí con múltiples vendedoras y separación entre efectivo y transferencias.',
    ])->middleware('can:caja.ver')->name('caja');

    Route::view('retornables', 'modulos.prototipo', [
        'titulo' => 'Control de Envases Retornables',
        'descripcion' => 'Módulo identificado como prototipo en Etapa P. El control de jabas y envases vacíos pendientes opera en R1.',
        'detalle' => 'Llevará el saldo de envases retornables entregados a clientes y devueltos a camiones repartidores.',
    ])->middleware('can:inventario.ver')->name('retornables');

    Route::view('reportes', 'modulos.prototipo', [
        'titulo' => 'Reportes Gerenciales y Márgenes',
        'descripcion' => 'Módulo identificado como prototipo en Etapa P. Los reportes exportables de rentabilidad y rotación operan en R1.',
        'detalle' => 'Consolidará ventas por período, productos más vendidos, mermas y márgenes reales exclusivos para la Propietaria.',
    ])->middleware('can:reportes.ver')->name('reportes');

    Route::view('auditoria', 'modulos.prototipo', [
        'titulo' => 'Bitácora de Auditoría',
        'descripcion' => 'Módulo identificado como prototipo en Etapa P. El registro inmutable de eventos críticos opera en R1.',
        'detalle' => 'Registrará cambios de precio, movimientos de inventario, aperturas de caja y gestión de cuentas con usuario y fecha.',
    ])->middleware('can:auditoria.ver')->name('auditoria');
});

require __DIR__.'/auth.php';
