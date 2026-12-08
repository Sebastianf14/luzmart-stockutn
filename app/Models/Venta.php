<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $fillable = ['user_id', 'metodo_pago', 'total', 'costo_total', 'recibido', 'cambio'];

    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles() {
        return $this->hasMany(VentaDetalle::class);
    }
}
