<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'categoria_id', 'proveedor_id', 'sku', 'codigo_barras',
        'nombre', 'unidad_base', 'presentacion', 'costo_unitario',
        'precio_venta', 'stock_minimo', 'activo',
    ];

    public function categoria() {
        return $this->belongsTo(Categoria::class);
    }

    public function proveedor() {
        return $this->belongsTo(Proveedor::class);
    }

    public function existencias() {
        return $this->hasMany(Existencia::class);
    }

    public function getStockTotalAttribute() {
        return $this->existencias->sum('cantidad');
    }
}
