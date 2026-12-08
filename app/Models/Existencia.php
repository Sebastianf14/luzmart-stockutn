<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Existencia extends Model
{
    protected $table = 'existencias';
    protected $fillable = ['producto_id', 'ubicacion', 'cantidad', 'fecha_caducidad'];

    public function producto() {
        return $this->belongsTo(Producto::class);
    }
}
