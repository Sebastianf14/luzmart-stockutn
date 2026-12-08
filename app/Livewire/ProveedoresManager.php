<?php

namespace App\Livewire;

use App\Models\Proveedor;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ProveedoresManager extends Component
{
    public string $buscar = '';
    public bool $mostrarModal = false;
    public ?int $proveedorId = null;

    public string $nombre = '';
    public string $ruc = '';
    public string $contacto = '';
    public string $celular = '';
    public string $email = '';
    public string $direccion = '';
    public string $descripcion = '';
    public bool $activo = true;

    public function abrirCrear()
    {
        Gate::authorize('proveedores.gestionar');
        $this->reset(['proveedorId', 'nombre', 'ruc', 'contacto', 'celular', 'email', 'direccion', 'descripcion']);
        $this->activo = true;
        $this->mostrarModal = true;
    }

    public function abrirEditar(int $id)
    {
        Gate::authorize('proveedores.gestionar');
        $prov = Proveedor::findOrFail($id);
        $this->proveedorId = $prov->id;
        $this->nombre = $prov->nombre;
        $this->ruc = $prov->ruc ?? '';
        $this->contacto = $prov->contacto ?? '';
        $this->celular = $prov->celular ?? ($prov->telefono ?? '');
        $this->email = $prov->email ?? '';
        $this->direccion = $prov->direccion ?? '';
        $this->descripcion = $prov->descripcion ?? '';
        $this->activo = (bool) $prov->activo;
        $this->mostrarModal = true;
    }

    public function guardar()
    {
        Gate::authorize('proveedores.gestionar');

        $this->validate([
            'nombre' => 'required|string|max:150',
            'ruc' => 'nullable|string|max:20',
            'contacto' => 'nullable|string|max:120',
            'celular' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:500',
        ]);

        Proveedor::updateOrCreate(
            ['id' => $this->proveedorId],
            [
                'nombre' => $this->nombre,
                'ruc' => $this->ruc ?: null,
                'contacto' => $this->contacto ?: null,
                'telefono' => $this->celular,
                'celular' => $this->celular,
                'email' => $this->email ?: null,
                'direccion' => $this->direccion ?: null,
                'descripcion' => $this->descripcion ?: null,
                'activo' => $this->activo,
            ]
        );

        $this->mostrarModal = false;
        session()->flash('mensaje', 'Proveedor guardado correctamente.');
    }

    public function toggleActivo(int $id)
    {
        Gate::authorize('proveedores.gestionar');
        $prov = Proveedor::findOrFail($id);
        $prov->update(['activo' => !$prov->activo]);
        session()->flash('mensaje', 'Estado del proveedor actualizado.');
    }

    public function render()
    {
        Gate::authorize('proveedores.gestionar');

        $proveedores = Proveedor::when($this->buscar, function ($q) {
                $term = '%' . $this->buscar . '%';
                $q->where(fn ($sub) => $sub->where('nombre', 'ilike', $term)
                    ->orWhere('ruc', 'ilike', $term)
                    ->orWhere('celular', 'ilike', $term)
                    ->orWhere('email', 'ilike', $term));
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.proveedores-manager', [
            'proveedores' => $proveedores,
        ]);
    }
}
