<?php

use Livewire\Volt\Component;
use App\Models\Proveedor;
use Illuminate\Validation\Rule;

new class extends Component {
    public $proveedores;
    public $nombre, $empresa, $correo, $telefono, $ciudad, $descripcion, $estado = 'activo', $comentarios;
    public $editingId = null;
    public $search = '';

    public function mount()
    {
        $this->loadProveedores();
    }

    public function loadProveedores()
    {
        $this->proveedores = Proveedor::query()
            ->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('empresa', 'like', '%' . $this->search . '%')
            ->orWhere('correo', 'like', '%' . $this->search . '%')
            ->latest()
            ->get();
    }

    public function updatedSearch()
    {
        $this->loadProveedores();
    }

    public function save()
    {
        $validated = $this->validate([
            'nombre'      => 'required|string|max:255',
            'empresa'     => 'nullable|string|max:255',
            'correo'      => ['nullable', 'email', 'max:255'],
            'telefono'    => 'nullable|string|max:20',
            'ciudad'      => 'nullable|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'estado'      => 'required|in:activo,inactivo,pendiente',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        if ($this->editingId) {
            Proveedor::find($this->editingId)->update($validated);
        } else {
            Proveedor::create($validated);
        }

        $this->reset(['nombre', 'empresa', 'correo', 'telefono', 'ciudad', 'descripcion', 'estado', 'comentarios', 'editingId']);
        $this->estado = 'activo';
        $this->loadProveedores();
        $this->dispatch('close-modal', 'proveedor-form');
    }

    public function edit($id)
    {
        $p = Proveedor::find($id);
        $this->editingId   = $id;
        $this->nombre      = $p->nombre;
        $this->empresa     = $p->empresa;
        $this->correo      = $p->correo;
        $this->telefono    = $p->telefono;
        $this->ciudad      = $p->ciudad;
        $this->descripcion = $p->descripcion;
        $this->estado      = $p->estado;
        $this->comentarios = $p->comentarios;
        $this->dispatch('open-modal', 'proveedor-form');
    }

    public function delete($id)
    {
        Proveedor::find($id)->delete();
        $this->loadProveedores();
    }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div class="relative w-72">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                <svg class="h-5 w-5 text-sunset-coffee/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live="search" type="text" placeholder="Buscar proveedores..." class="pl-10 block w-full rounded-lg border-sunset-coffee/10 bg-white text-sunset-coffee focus:border-sc-primary focus:ring-sc-primary sm:text-sm lux-transition">
        </div>

        <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'proveedor-form')">
            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Nuevo Proveedor') }}
        </x-primary-button>
    </div>

    <!-- Table -->
    <div class="bg-white overflow-hidden shadow-sutil sm:rounded-xl border border-sunset-coffee/10">
        <table class="min-w-full divide-y divide-sunset-coffee/10">
            <thead class="bg-sunset-coffee/[0.03]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40 uppercase tracking-wider">Proveedor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40 uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40 uppercase tracking-wider">Ciudad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-sunset-coffee/40 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-sunset-coffee/10">
                @forelse($proveedores as $proveedor)
                <tr class="group">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm font-semibold text-sunset-coffee">{{ $proveedor->nombre }}</p>
                        @if($proveedor->empresa)
                            <p class="text-[10px] text-sunset-coffee/40 uppercase tracking-wider">{{ $proveedor->empresa }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-sunset-coffee/70">
                        @if($proveedor->correo)
                            <div>{{ $proveedor->correo }}</div>
                        @endif
                        @if($proveedor->telefono)
                            <div class="text-[10px] text-sunset-coffee/40 tracking-wider">{{ $proveedor->telefono }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-sunset-coffee/60">
                        {{ $proveedor->ciudad ?: '—' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $badgeColors = [
                                'activo'    => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'inactivo'  => 'bg-rose-100 text-rose-800 border-rose-200',
                                'pendiente' => 'bg-amber-100 text-amber-800 border-amber-200',
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-md text-[9px] font-semibold uppercase tracking-[0.1em] border {{ $badgeColors[$proveedor->estado] }}">
                            {{ ucfirst($proveedor->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end items-center space-x-1">
                            <a href="{{ route('proveedores.show', $proveedor) }}" wire:navigate class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-info hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Ver Detalle">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver
                            </a>
                            <button wire:click="edit({{ $proveedor->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-warning hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Editar">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Editar
                            </button>
                            <button onclick="confirm('¿Eliminar este proveedor?') || event.stopImmediatePropagation()" wire:click="delete({{ $proveedor->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-danger hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Eliminar">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center text-sm text-sunset-coffee/40 italic">
                        No hay proveedores registrados.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    <x-modal name="proveedor-form" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="save" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingId ? 'Editar Proveedor' : 'Nuevo Proveedor' }}
            </h2>

            <div class="mt-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="prov_nombre" value="Nombre *" />
                        <x-text-input id="prov_nombre" type="text" class="mt-1 block w-full" wire:model="nombre" />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="prov_empresa" value="Empresa" />
                        <x-text-input id="prov_empresa" type="text" class="mt-1 block w-full" wire:model="empresa" />
                        <x-input-error :messages="$errors->get('empresa')" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="prov_correo" value="Correo" />
                        <x-text-input id="prov_correo" type="email" class="mt-1 block w-full" wire:model="correo" />
                        <x-input-error :messages="$errors->get('correo')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="prov_telefono" value="Teléfono" />
                        <x-text-input id="prov_telefono" type="text" class="mt-1 block w-full" wire:model="telefono" />
                        <x-input-error :messages="$errors->get('telefono')" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="prov_ciudad" value="Ciudad" />
                        <x-text-input id="prov_ciudad" type="text" class="mt-1 block w-full" wire:model="ciudad" />
                        <x-input-error :messages="$errors->get('ciudad')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="prov_estado" value="Estado" />
                        <select id="prov_estado" wire:model="estado" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="activo">Activo</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                        <x-input-error :messages="$errors->get('estado')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <x-input-label for="prov_descripcion" value="Productos / Servicios" />
                    <textarea id="prov_descripcion" wire:model="descripcion" rows="2" placeholder="¿Qué ofrece este proveedor?" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                    <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="prov_comentarios" value="Comentarios" />
                    <textarea id="prov_comentarios" wire:model="comentarios" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                    <x-input-error :messages="$errors->get('comentarios')" class="mt-1" />
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>
                <x-primary-button>
                    Guardar
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</div>
