<?php

use Livewire\Volt\Component;
use App\Models\TrabajadorObra;

new class extends Component {
    public $trabajadores;
    public $nombre, $oficio, $telefono, $estado = 'candidato';
    public $editingId = null;
    public $search = '';

    public function mount()
    {
        $this->loadTrabajadores();
    }

    public function loadTrabajadores()
    {
        $this->trabajadores = TrabajadorObra::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('oficio', 'like', '%' . $this->search . '%')
                      ->orWhere('telefono', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->get();
    }

    public function updatedSearch()
    {
        $this->loadTrabajadores();
    }

    public function save()
    {
        $validated = $this->validate([
            'nombre' => 'nullable|string|max:255',
            'oficio' => 'nullable|string|max:255',
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:candidato,entrevistado,contratado,rechazado',
        ]);

        if ($this->editingId) {
            TrabajadorObra::find($this->editingId)->update($validated);
        } else {
            TrabajadorObra::create($validated);
        }

        $this->reset(['nombre', 'oficio', 'telefono', 'estado', 'editingId']);
        $this->loadTrabajadores();
        $this->dispatch('close-modal', 'trabajador-form');
    }

    public function edit($id)
    {
        $trabajador = TrabajadorObra::find($id);
        $this->editingId = $id;
        $this->nombre = $trabajador->nombre;
        $this->oficio = $trabajador->oficio;
        $this->telefono = $trabajador->telefono;
        $this->estado = $trabajador->estado;
        $this->dispatch('open-modal', 'trabajador-form');
    }

    public function delete($id)
    {
        TrabajadorObra::find($id)->delete();
        $this->loadTrabajadores();
    }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-sunset-coffee/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input wire:model.live="search" type="text" placeholder="Buscar trabajadores..." class="pl-10 block w-full rounded-lg border-sunset-coffee/10 bg-white text-sunset-coffee focus:border-sc-primary focus:ring-sc-primary sm:text-sm lux-transition">
            </div>
        
        <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'trabajador-form')">
            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Nuevo Trabajador') }}
        </x-primary-button>
    </div>

    <!-- Tabla -->
    <div class="bg-white overflow-hidden shadow-sutil sm:rounded-xl border border-sunset-coffee/10">
        <table class="min-w-full divide-y divide-sunset-coffee/10">
            <thead class="bg-sunset-coffee/[0.03]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-sunset-coffee/50 uppercase tracking-widest">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-sunset-coffee/50 uppercase tracking-widest">Oficio</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-sunset-coffee/50 uppercase tracking-widest">Teléfono</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-sunset-coffee/50 uppercase tracking-widest">Estado</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-sunset-coffee/50 uppercase tracking-widest">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-sunset-coffee/10">
                @foreach($trabajadores as $trabajador)
                <tr class="group">
                    <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-xl bg-sc-primary/10 flex items-center justify-center text-sc-primary font-bold text-xs uppercase">
                                        {{ $trabajador->nombre ? collect(explode(' ', $trabajador->nombre))->map(fn($n) => $n[0])->take(2)->join('') : '?' }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-sunset-coffee">
                                            {{ $trabajador->nombre ?? 'Trabajador sin nombre' }}
                                        </div>
                                        <div class="text-[10px] text-sunset-coffee/40 uppercase tracking-widest font-black">
                                            #{{ str_pad($trabajador->id, 3, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </div>
                                </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs font-semibold text-sunset-coffee/70">
                        {{ $trabajador->oficio }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-[10px] text-sunset-coffee/50 tracking-wider">
                        {{ $trabajador->telefono }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $badgeClasses = 'bg-sunset-coffee/5 text-sc-primary border-sunset-coffee/10';
                        @endphp
                        <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-[0.1em] border {{ $badgeClasses }}">
                            {{ ucfirst($trabajador->estado) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end items-center space-x-1">
                            <a href="{{ route('trabajadores.show', $trabajador) }}" wire:navigate class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-info hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Ver Detalle">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver
                            </a>
                            <button wire:click="edit({{ $trabajador->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-warning hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Editar">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Editar
                            </button>
                            <button onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()" wire:click="delete({{ $trabajador->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sc-danger hover:bg-sunset-coffee/5 rounded-lg lux-transition text-xs font-semibold" title="Eliminar">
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
    <x-modal name="trabajador-form" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="save" class="p-6">
            <h2 class="text-lg font-medium text-gray-900 ">
                {{ $editingId ? 'Editar Trabajador' : 'Nuevo Trabajador' }}
            </h2>

            <div class="mt-6 space-y-4">
                <div>
                    <x-input-label for="nombre_trabajador" value="Nombre" />
                    <x-text-input id="nombre_trabajador" type="text" class="mt-1 block w-full" wire:model="nombre" />
                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="oficio" value="Oficio" />
                    <x-text-input id="oficio" type="text" class="mt-1 block w-full" wire:model="oficio" />
                    <x-input-error :messages="$errors->get('oficio')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="telefono_trabajador" value="Teléfono" />
                    <x-text-input id="telefono_trabajador" type="text" class="mt-1 block w-full" wire:model="telefono" />
                    <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="estado_trabajador" value="Estado" />
                    <select id="estado_trabajador" wire:model="estado" class="mt-1 block w-full border-gray-300    focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="candidato">Candidato</option>
                        <option value="entrevistado">Entrevistado</option>
                        <option value="contratado">Contratado</option>
                        <option value="rechazado">Rechazado</option>
                    </select>
                    <x-input-error :messages="$errors->get('estado')" class="mt-2" />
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
