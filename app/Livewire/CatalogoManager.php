<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Existencia;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogoManager extends Component
{
    use WithPagination;

    public string $buscar = '';
    public string $categoriaFiltro = '';
    public bool $mostrarModal = false;
    public ?int $productoId = null;

    public string $sku = '';
    public string $codigo_barras = '';
    public string $nombre = '';
    public $categoria_id = '';
    public $proveedor_id = '';
    public string $presentacion = 'Unidad';
    public $costo_unitario = '';
    public $precio_venta = '';
    public int $stock_minimo = 5;
    public bool $activo = true;

    public function updatingBuscar() { $this->resetPage(); }
    public function updatingCategoriaFiltro() { $this->resetPage(); }

    public function abrirCrear()
    {
        Gate::authorize('productos.gestionar');
        $this->reset(['productoId', 'codigo_barras', 'nombre', 'categoria_id', 'proveedor_id', 'costo_unitario', 'precio_venta']);
        $siguienteNumero = (Producto::max('id') ?? 0) + 1;
        $this->sku = 'SKU-' . str_pad((string) $siguienteNumero, 3, '0', STR_PAD_LEFT);
        $this->presentacion = 'Unidad';
        $this->stock_minimo = 5;
        $this->activo = true;
        $this->mostrarModal = true;
    }

    public function abrirEditar(int $id)
    {
        Gate::authorize('productos.gestionar');
        $prod = Producto::findOrFail($id);
        $this->productoId = $prod->id;
        $this->sku = $prod->sku;
        $this->codigo_barras = $prod->codigo_barras ?? '';
        $this->nombre = $prod->nombre;
        $this->categoria_id = $prod->categoria_id;
        $this->proveedor_id = $prod->proveedor_id ?? '';
        $this->presentacion = $prod->presentacion;
        $this->costo_unitario = $prod->costo_unitario;
        $this->precio_venta = $prod->precio_venta;
        $this->stock_minimo = $prod->stock_minimo;
        $this->activo = $prod->activo;
        $this->mostrarModal = true;
    }

    public function guardar()
    {
        Gate::authorize('productos.gestionar');

        if (!$this->productoId && empty($this->sku)) {
            $siguienteNumero = (Producto::max('id') ?? 0) + 1;
            $this->sku = 'SKU-' . str_pad((string) $siguienteNumero, 3, '0', STR_PAD_LEFT);
        }

        $rules = [
            'sku' => 'required|string|max:40|unique:productos,sku,' . $this->productoId,
            'codigo_barras' => 'nullable|string|max:50|unique:productos,codigo_barras,' . $this->productoId,
            'nombre' => 'required|string|max:150',
            'categoria_id' => 'required|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'presentacion' => 'required|string|max:60',
            'stock_minimo' => 'required|integer|min:0',
        ];

        if (Gate::allows('precios.editar')) {
            $rules['precio_venta'] = 'required|numeric|min:0';
            $rules['costo_unitario'] = 'nullable|numeric|min:0';
        }

        $this->validate($rules);

        $data = [
            'sku' => $this->sku,
            'codigo_barras' => $this->codigo_barras ?: null,
            'nombre' => $this->nombre,
            'categoria_id' => $this->categoria_id,
            'proveedor_id' => $this->proveedor_id ?: null,
            'presentacion' => $this->presentacion,
            'stock_minimo' => $this->stock_minimo,
            'activo' => $this->activo,
        ];

        if (Gate::allows('precios.editar')) {
            $data['precio_venta'] = $this->precio_venta;
            $data['costo_unitario'] = $this->costo_unitario !== '' ? $this->costo_unitario : null;
        } elseif (!$this->productoId) {
            $data['precio_venta'] = 0;
        }

        $producto = Producto::updateOrCreate(['id' => $this->productoId], $data);

        if (!$this->productoId) {
            Existencia::firstOrCreate(['producto_id' => $producto->id, 'ubicacion' => 'ESTANTE'], ['cantidad' => 0]);
        }

        $this->mostrarModal = false;
        session()->flash('mensaje', 'Producto guardado correctamente.');
    }

    public function render()
    {
        $productos = Producto::with(['categoria', 'existencias'])
            ->when($this->buscar, function ($q) {
                $term = '%' . $this->buscar . '%';
                $q->where(fn ($sub) => $sub->where('nombre', 'ilike', $term)
                    ->orWhere('sku', 'ilike', $term)
                    ->orWhere('codigo_barras', 'ilike', $term));
            })
            ->when($this->categoriaFiltro, fn ($q) => $q->where('categoria_id', $this->categoriaFiltro))
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('livewire.catalogo-manager', [
            'productos' => $productos,
            'categorias' => Categoria::where('activo', true)->get(),
            'proveedores' => Proveedor::where('activo', true)->get(),
            'puedeVerPreciosCostos' => Gate::allows('precios.editar'),
            'puedeGestionar' => Gate::allows('productos.gestionar'),
        ]);
    }
}
