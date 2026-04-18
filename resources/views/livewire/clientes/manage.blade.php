<?php

use Livewire\Volt\Component;
use App\Models\Cliente;
use Illuminate\Validation\Rule;

new class extends Component {
    public $clientes;
    public $nombre, $correo, $telefono, $estado = 'prospecto';
    public $ciudad, $comentarios;
    public $editingId = null;
    public $search = '';

    public function mount()
    {
        $this->loadClientes();
    }

    public function loadClientes()
    {
        $this->clientes = Cliente::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('correo', 'like', '%' . $this->search . '%')
                      ->orWhere('telefono', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->get();
    }

    public function updatedSearch()
    {
        $this->loadClientes();
    }

    public function save()
    {
        $validated = $this->validate([
            'nombre' => 'nullable|string|max:255',
            'correo' => ['nullable', 'email', Rule::unique('clientes', 'correo')->ignore($this->editingId)],
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:prospecto,en_negociacion,cerrado_ganado,cerrado_perdido',
            'ciudad' => 'nullable|string|max:100',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        if ($this->editingId) {
            Cliente::find($this->editingId)->update($validated);
        } else {
            Cliente::create($validated);
        }

        $this->reset(['nombre', 'correo', 'telefono', 'estado', 'ciudad', 'comentarios', 'editingId']);
        $this->loadClientes();
        $this->dispatch('close-modal', 'cliente-form');
    }

    public function edit($id)
    {
        $cliente = Cliente::find($id);
        $this->editingId = $id;
        $this->nombre = $cliente->nombre;
        $this->correo = $cliente->correo;
        $this->telefono = $cliente->telefono;
        $this->estado = $cliente->estado;
        $this->ciudad = $cliente->ciudad;
        $this->comentarios = $cliente->comentarios;
        $this->dispatch('open-modal', 'cliente-form');
    }

    public function delete($id)
    {
        Cliente::find($id)->delete();
        $this->loadClientes();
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
            <input wire:model.live="search" type="text" placeholder="Buscar clientes..." class="pl-10 block w-full rounded-lg border-sunset-coffee/10 bg-white text-sunset-coffee focus:border-sc-primary focus:ring-sc-primary sm:text-sm lux-transition">
        </div>
        
        <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'cliente-form')">
            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Nuevo Cliente') }}
        </x-primary-button>
    </div>

    <!-- Table -->
    <div class="bg-white overflow-hidden shadow-sutil sm:rounded-xl border border-sunset-coffee/10">
        <table class="min-w-full divide-y divide-sunset-coffee/10">
            <thead class="bg-sunset-coffee/[0.03]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40  uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40  uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-sunset-coffee/40  uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-sunset-coffee/40  uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white  divide-y divide-sunset-coffee/10 ">
                @foreach($clientes as $cliente)
                <tr class="group">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('clientes.show', $cliente) }}" wire:navigate class="text-sm font-semibold text-sunset-coffee hover:text-sc-info lux-transition">
                            {{ $cliente->nombre ?? 'Prospecto sin nombre' }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-xs font-semibold text-sunset-coffee/40 uppercase tracking-widest">ID #{{ $cliente->id }}</span>
                        <div class="text-[10px] text-sunset-coffee/40 tracking-wider">{{ $cliente->telefono }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $badgeColors = [
                                'prospecto' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'en_negociacion' => 'bg-sky-100 text-sky-800 border-sky-200',
                                'cerrado_ganado' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'cerrado_perdido' => 'bg-rose-100 text-rose-800 border-rose-200',
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-md text-[9px] font-semibold uppercase tracking-[0.1em] border {{ $badgeColors[$cliente->estado] }}">
                            {{ ucfirst($cliente->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end items-center space-x-1">
                            <a href="{{ route('clientes.show', $cliente) }}" wire:navigate class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-info hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Ver Detalle">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver
                            </a>
                            <button wire:click="edit({{ $cliente->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-warning hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Editar">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Editar
                            </button>
                            <button onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()" wire:click="delete({{ $cliente->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-danger hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Eliminar">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    <x-modal name="cliente-form" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="save" class="p-6">
            <h2 class="text-lg font-medium text-gray-900 ">
                {{ $editingId ? 'Editar Cliente' : 'Nuevo Cliente' }}
            </h2>

            <div class="mt-6 space-y-4">
                <div>
                    <x-input-label for="nombre" value="Nombre" />
                    <x-text-input id="nombre" type="text" class="mt-1 block w-full" wire:model="nombre" />
                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="correo" value="Correo" />
                    <x-text-input id="correo" type="email" class="mt-1 block w-full" wire:model="correo" />
                    <x-input-error :messages="$errors->get('correo')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="telefono" value="Teléfono" />
                    <x-text-input id="telefono" type="text" class="mt-1 block w-full" wire:model="telefono" />
                    <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="estado" value="Estado" />
                    <select id="estado" wire:model="estado" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="prospecto">Prospecto</option>
                        <option value="en_negociacion">En Negociación</option>
                        <option value="cerrado_ganado">Cerrado Ganado</option>
                        <option value="cerrado_perdido">Cerrado Perdido</option>
                    </select>
                    <x-input-error :messages="$errors->get('estado')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="ciudad" value="Ciudad" />
                    <x-text-input id="ciudad" type="text" class="mt-1 block w-full" wire:model="ciudad" />
                    <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="comentarios" value="Comentarios" />
                    <textarea id="comentarios" wire:model="comentarios" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                    <x-input-error :messages="$errors->get('comentarios')" class="mt-2" />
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
