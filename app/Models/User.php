<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'activo'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function roles() {
        return $this->belongsToMany(Rol::class, 'rol_usuario', 'user_id', 'rol_id');
    }

    public function tienePermiso(string $codigoPermiso): bool {
        return $this->roles()
            ->whereHas('permisos', fn ($q) => $q->where('codigo', $codigoPermiso))
            ->exists();
    }

    public function esRol(string $codigoRol): bool {
        return $this->roles()->where('codigo', $codigoRol)->exists();
    }
}
