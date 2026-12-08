<?php

namespace App\Livewire;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UsuariosManager extends Component
{
    public bool $mostrarModal = false;
    public ?int $usuarioId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public bool $activo = true;
    public array $rolesSeleccionados = [];

    public function abrirCrear()
    {
        Gate::authorize('usuarios.gestionar');
        $this->reset(['usuarioId', 'name', 'email', 'password', 'rolesSeleccionados']);
        $this->activo = true;
        $this->mostrarModal = true;
    }

    public function abrirEditar(int $id)
    {
        Gate::authorize('usuarios.gestionar');
        $user = User::with('roles')->findOrFail($id);
        $this->usuarioId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->activo = $user->activo;
        $this->rolesSeleccionados = $user->roles->pluck('id')->map(fn ($v) => (string) $v)->toArray();
        $this->mostrarModal = true;
    }

    public function guardar()
    {
        Gate::authorize('usuarios.gestionar');

        $this->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $this->usuarioId,
            'password' => $this->usuarioId ? 'nullable|min:8' : 'required|min:8',
            'rolesSeleccionados' => 'required|array|min:1',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'activo' => $this->activo,
        ];

        if ($this->password !== '') {
            $data['password'] = Hash::make($this->password);
        }

        $user = User::updateOrCreate(['id' => $this->usuarioId], $data);
        $user->roles()->sync($this->rolesSeleccionados);

        $this->mostrarModal = false;
        session()->flash('mensaje', 'Usuario actualizado correctamente.');
    }

    public function toggleActivo(int $id)
    {
        Gate::authorize('usuarios.gestionar');
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            session()->flash('error', 'No puedes desactivar tu propia cuenta.');
            return;
        }
        $user->update(['activo' => !$user->activo]);
    }

    public function render()
    {
        Gate::authorize('usuarios.gestionar');
        return view('livewire.usuarios-manager', [
            'usuarios' => User::with('roles')->orderBy('id')->get(),
            'roles' => Rol::all(),
        ]);
    }
}
