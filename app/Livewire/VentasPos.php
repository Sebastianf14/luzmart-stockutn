<?php

namespace App\Livewire;

use App\Models\Existencia;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class VentasPos extends Component
{
    public string $buscar = '';
    public array $carrito = [];
    public string $metodo_pago = 'EFECTIVO';

    public function agregarProducto(int $productoId)
    {
        $prod = Producto::with('existencias')->findOrFail($productoId);
        $stockDisponible = (float) $prod->existencias->sum('cantidad');
        $enCarrito = $this->carrito[$productoId]['cantidad'] ?? 0;

        if ($enCarrito + 1 > $stockDisponible) {
            session()->flash('error', "Stock insuficiente para {$prod->nombre} (disponible: {$stockDisponible}).");
            return;
        }

        if (isset($this->carrito[$productoId])) {
            $this->carrito[$productoId]['cantidad']++;
        } else {
            $this->carrito[$productoId] = [
                'id' => $prod->id,
                'sku' => $prod->sku,
                'nombre' => $prod->nombre,
                'precio' => (float) $prod->precio_venta,
                'costo' => (float) ($prod->costo_unitario ?? 0),
                'cantidad' => 1,
                'stock' => $stockDisponible,
            ];
        }
    }

    public function quitarItem(int $productoId)
    {
        unset($this->carrito[$productoId]);
    }

    public function getTotalProperty(): float
    {
        return round(collect($this->carrito)->sum(fn ($item) => $item['precio'] * $item['cantidad']), 2);
    }

    public function confirmarVenta()
    {
        if (empty($this->carrito)) {
            session()->flash('error', 'El carrito está vacío.');
            return;
        }

        try {
            DB::transaction(function () {
                $costoTotal = 0;

                foreach ($this->carrito as $item) {
                    $existencias = Existencia::where('producto_id', $item['id'])
                        ->orderByRaw("CASE WHEN ubicacion = 'ESTANTE' THEN 1 ELSE 2 END")
                        ->lockForUpdate()
                        ->get();

                    $disponible = (float) $existencias->sum('cantidad');
                    if ($disponible < $item['cantidad']) {
                        throw new \Exception("Stock insuficiente para {$item['nombre']}.");
                    }

                    $porDescontar = $item['cantidad'];
                    foreach ($existencias as $ex) {
                        if ($porDescontar <= 0) break;
                        $descuento = min((float) $ex->cantidad, $porDescontar);
                        $ex->decrement('cantidad', $descuento);
                        $porDescontar -= $descuento;
                    }

                    $costoTotal += $item['costo'] * $item['cantidad'];
                }

                $venta = Venta::create([
                    'user_id' => auth()->id(),
                    'metodo_pago' => $this->metodo_pago,
                    'total' => $this->total,
                    'costo_total' => round($costoTotal, 2),
                    'recibido' => $this->total,
                    'cambio' => 0,
                ]);

                foreach ($this->carrito as $item) {
                    VentaDetalle::create([
                        'venta_id' => $venta->id,
                        'producto_id' => $item['id'],
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                        'costo_unitario' => $item['costo'],
                        'subtotal' => round($item['precio'] * $item['cantidad'], 2),
                    ]);
                }
            });

            $this->reset(['carrito']);
            session()->flash('mensaje', 'Venta registrada y stock descontado correctamente.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $productos = Producto::with('existencias')
            ->where('activo', true)
            ->when($this->buscar, function ($q) {
                $term = '%' . $this->buscar . '%';
                $q->where(fn ($sub) => $sub->where('nombre', 'ilike', $term)
                    ->orWhere('sku', 'ilike', $term)
                    ->orWhere('codigo_barras', 'ilike', $term));
            })
            ->orderBy('nombre')
            ->limit(10)
            ->get();

        $ventasHoy = Venta::with('usuario', 'detalles.producto')
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('livewire.ventas-pos', [
            'productos' => $productos,
            'ventasHoy' => $ventasHoy,
            'totalVendidoHoy' => $ventasHoy->sum('total'),
            'gananciaHoy' => $ventasHoy->sum('total') - $ventasHoy->sum('costo_total'),
            'puedeVerGanancia' => auth()->user()->tienePermiso('precios.editar'),
        ]);
    }
}
