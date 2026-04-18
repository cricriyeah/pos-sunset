<?php

use Livewire\Volt\Component;
use App\Models\Cliente;
use App\Models\Cita;
use App\Models\Nota;
use App\Models\Media;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public Cliente $cliente;
    public $docFiles = [];
    public $photoFiles = [];
    public $activeTab = 'info';

    // Inline edit state
    public $nombre;
    public $correo;
    public $telefono;
    public $estado;
    public $ciudad;
    public $comentarios;

    // Citas form
    public $citaFecha;
    public $citaDescripcion;
    public $citaEstado = 'pendiente';

    // Notas form
    public $notaContenido = '';

    public function mount(Cliente $cliente)
    {
        $this->cliente = $cliente;
        $this->nombre = $cliente->nombre;
        $this->correo = $cliente->correo;
        $this->telefono = $cliente->telefono;
        $this->estado = $cliente->estado;
        $this->ciudad = $cliente->ciudad;
        $this->comentarios = $cliente->comentarios;
    }

    public function updateField($field)
    {
        $this->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:clientes,correo,' . $this->cliente->id,
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:prospecto,en_negociacion,cerrado_ganado,cerrado_perdido',
            'ciudad' => 'nullable|string|max:100',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        $this->cliente->update([
            $field => $this->$field
        ]);

        $this->dispatch('notify', 'Campo actualizado');
    }

    public function saveCita()
    {
        $this->validate([
            'citaFecha'       => 'required|date',
            'citaDescripcion' => 'nullable|string|max:1000',
            'citaEstado'      => 'required|in:pendiente,realizada,cancelada',
        ]);

        $this->cliente->citas()->create([
            'fecha'       => $this->citaFecha,
            'descripcion' => $this->citaDescripcion,
            'estado'      => $this->citaEstado,
        ]);

        $this->reset(['citaFecha', 'citaDescripcion', 'citaEstado']);
        $this->citaEstado = 'pendiente';
        $this->cliente->load('citas');
        $this->dispatch('close-modal', 'cita-form');
        $this->dispatch('notify', 'Cita agendada');
    }

    public function updateCitaEstado($id, $estado)
    {
        Cita::findOrFail($id)->update(['estado' => $estado]);
        $this->cliente->load('citas');
        $this->dispatch('notify', 'Estado de cita actualizado');
    }

    public function deleteCita($id)
    {
        Cita::findOrFail($id)->delete();
        $this->cliente->load('citas');
        $this->dispatch('notify', 'Cita eliminada');
    }

    public function saveNota()
    {
        $this->validate([
            'notaContenido' => 'required|string|max:5000',
        ]);

        $this->cliente->notas()->create([
            'contenido' => $this->notaContenido,
        ]);

        $this->notaContenido = '';
        $this->cliente->load('notas');
        $this->dispatch('close-modal', 'nota-form');
        $this->dispatch('notify', 'Nota guardada');
    }

    public function deleteNota($id)
    {
        Nota::findOrFail($id)->delete();
        $this->cliente->load('notas');
        $this->dispatch('notify', 'Nota eliminada');
    }

    public function updatedDocFiles()
    {
        $this->validate([
            'docFiles.*' => 'mimes:pdf,doc,docx,xls,xlsx,txt|max:10240',
        ]);

        foreach ($this->docFiles as $file) {
            $path = $file->store('documentos', 'public');
            
            $this->cliente->media()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'collection' => 'documentos',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        $this->docFiles = [];
        $this->cliente->load('media');
        $this->dispatch('notify', 'Documentos subidos correctamente');
    }

    public function updatedPhotoFiles()
    {
        $this->validate([
            'photoFiles.*' => 'image|max:5120',
        ]);

        foreach ($this->photoFiles as $file) {
            $path = $file->store('fotos', 'public');
            
            $this->cliente->media()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'collection' => 'fotos',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        $this->photoFiles = [];
        $this->cliente->load('media');
        $this->dispatch('notify', 'Fotos añadidas correctamente');
    }

    public function deleteMedia($id)
    {
        $media = Media::findOrFail($id);
        Storage::disk('public')->delete($media->file_path);
        $media->delete();
        
        $this->cliente->load('media');
        $this->dispatch('notify', 'Archivo eliminado');
    }
}; ?>

<div class="space-y-8 animate-fade-in">
    <!-- Header Card -->
    <div class="bg-white rounded-2xl shadow-sutil border border-sunset-coffee/10 overflow-hidden">
        <div class="p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center space-x-6">
                <div class="h-24 w-24 rounded-2xl bg-sunset-coffee/5 flex items-center justify-center text-sc-info text-3xl font-semibold shadow-inner border border-sunset-coffee/10">
                    {{ substr($nombre, 0, 1) }}
                </div>
                <div class="space-y-1">
                    <div x-data="{ editing: false }" class="flex items-center space-x-2">
                        <template x-if="!editing">
                            <h1 @click="editing = true" class="text-3xl font-semibold text-sunset-coffee cursor-pointer hover:text-sc-primary lux-transition">
                                {{ $nombre }}
                            </h1>
                        </template>
                        <template x-if="editing">
                            <input 
                                wire:model.blur="nombre" 
                                x-on:keydown.enter="editing = false; $wire.updateField('nombre')" 
                                x-on:click.away="editing = false; $wire.updateField('nombre')"
                                type="text" 
                                class="text-3xl font-semibold text-sunset-coffee border-b-2 border-sc-primary focus:outline-none bg-transparent"
                                autofocus
                            >
                        </template>
                    </div>
                    <p class="text-sunset-coffee/40 font-semibold uppercase tracking-[0.2em] text-[10px]">CLIENTE #{{ $cliente->id }}</p>
                    
                    <div class="mt-2">
                        <select wire:model.change="estado" wire:change="updateField('estado')" class="bg-sunset-coffee/5 border-sunset-coffee/10 rounded-full px-4 py-1 text-[10px] font-semibold uppercase tracking-widest text-sc-primary focus:ring-1 focus:ring-sc-primary lux-transition">
                            <option value="prospecto">Prospecto</option>
                            <option value="en_negociacion">En Negociación</option>
                            <option value="cerrado_ganado">Cerrado Ganado</option>
                            <option value="cerrado_perdido">Cerrado Perdido</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex space-x-3">
                <button onclick="window.history.back()" class="px-6 py-2 rounded-lg border border-sunset-coffee/10 text-sunset-coffee/60 hover:bg-sunset-coffee/5 lux-transition text-sm font-semibold">
                    Volver
                </button>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex border-t border-sunset-coffee/10 bg-sunset-coffee/[0.03] px-8">
            <button @click="$wire.activeTab = 'info'" :class="$wire.activeTab === 'info' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Información
            </button>
            <button @click="$wire.activeTab = 'citas'" :class="$wire.activeTab === 'citas' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Citas
                @if($cliente->citas->where('estado', 'pendiente')->count())
                    <span class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-sc-info text-white text-[8px] font-bold">
                        {{ $cliente->citas->where('estado', 'pendiente')->count() }}
                    </span>
                @endif
            </button>
            <button @click="$wire.activeTab = 'docs'" :class="$wire.activeTab === 'docs' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Documentos
            </button>
            <button @click="$wire.activeTab = 'notas'" :class="$wire.activeTab === 'notas' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Notas
                @if($cliente->notas->count())
                    <span class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-sunset-coffee/20 text-sunset-coffee text-[8px] font-bold">
                        {{ $cliente->notas->count() }}
                    </span>
                @endif
            </button>
            <button @click="$wire.activeTab = 'fotos'" :class="$wire.activeTab === 'fotos' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Galería de Fotos
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="min-h-[400px]">

        <!-- Info Tab -->
        <div x-show="$wire.activeTab === 'info'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10 space-y-6">
                <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em] border-b border-sunset-coffee/10 pb-4">Detalles de Contacto</h3>
                
                <div class="space-y-4">
                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Correo Electrónico</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition">{{ $correo }}</p>
                        </template>
                        <template x-if="editing">
                            <input wire:model.blur="correo" x-on:keydown.enter="editing = false; $wire.updateField('correo')" x-on:click.away="editing = false" type="email" class="w-full text-sunset-coffee border-b border-sc-primary focus:outline-none bg-transparent py-1">
                        </template>
                    </div>

                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Teléfono</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition">{{ $telefono }}</p>
                        </template>
                        <template x-if="editing">
                            <input wire:model.blur="telefono" x-on:keydown.enter="editing = false; $wire.updateField('telefono')" x-on:click.away="editing = false" type="text" class="w-full text-sunset-coffee border-b border-sc-primary focus:outline-none bg-transparent py-1">
                        </template>
                    </div>

                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Ciudad</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition">{{ $ciudad ?: '—' }}</p>
                        </template>
                        <template x-if="editing">
                            <input wire:model.blur="ciudad" x-on:keydown.enter="editing = false; $wire.updateField('ciudad')" x-on:click.away="editing = false" type="text" class="w-full text-sunset-coffee border-b border-sc-primary focus:outline-none bg-transparent py-1">
                        </template>
                    </div>

                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Comentarios</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition whitespace-pre-line">{{ $comentarios ?: '—' }}</p>
                        </template>
                        <template x-if="editing">
                            <textarea wire:model.blur="comentarios" x-on:keydown.ctrl.enter="editing = false; $wire.updateField('comentarios')" x-on:click.away="editing = false" rows="4" class="w-full text-sunset-coffee border border-sc-primary rounded-lg focus:outline-none bg-transparent py-1 px-2 text-sm"></textarea>
                        </template>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em] border-b border-sunset-coffee/10 pb-4">Actividad Reciente</h3>
                <div class="mt-6 space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="h-2 w-2 rounded-full bg-sc-info mt-1.5 shadow-lg shadow-sc-info/40"></div>
                        <div>
                            <p class="text-sm text-sunset-coffee font-semibold">Perfil creado</p>
                            <p class="text-xs text-sunset-coffee/40">{{ $cliente->created_at->format('d M, Y - H:i') }}</p>
                        </div>
                    </div>
                    @foreach($cliente->citas->take(3) as $cita)
                    <div class="flex items-start space-x-4">
                        <div class="h-2 w-2 rounded-full bg-amber-400 mt-1.5 shadow-lg shadow-amber-400/40"></div>
                        <div>
                            <p class="text-sm text-sunset-coffee font-semibold">Cita — {{ $cita->fecha->format('d M, Y H:i') }}</p>
                            @if($cita->descripcion)
                                <p class="text-xs text-sunset-coffee/40 truncate max-w-xs">{{ $cita->descripcion }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Citas Tab -->
        <div x-show="$wire.activeTab === 'citas'" x-transition class="space-y-6">

            <!-- Citas History -->
            <div class="bg-white rounded-2xl shadow-sutil border border-sunset-coffee/10 overflow-hidden">
                <div class="px-8 py-5 border-b border-sunset-coffee/10 flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Historial de Citas</h3>
                        <span class="text-[10px] font-bold text-sunset-coffee/30 uppercase tracking-widest">{{ $cliente->citas->count() }} {{ $cliente->citas->count() === 1 ? 'cita' : 'citas' }}</span>
                    </div>
                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'cita-form')">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Nueva Cita
                    </x-primary-button>
                </div>

                @if($cliente->citas->isEmpty())
                    <div class="py-16 text-center">
                        <svg class="h-10 w-10 text-sunset-coffee/20 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-sunset-coffee/40 italic">No hay citas registradas.</p>
                    </div>
                @else
                    <div class="divide-y divide-sunset-coffee/10">
                        @foreach($cliente->citas as $cita)
                        @php
                            $citaBadge = [
                                'pendiente'  => ['bg-amber-100 text-amber-800 border-amber-200',  'Pendiente'],
                                'realizada'  => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Realizada'],
                                'cancelada'  => ['bg-rose-100 text-rose-800 border-rose-200',    'Cancelada'],
                            ][$cita->estado];
                        @endphp
                        <div class="px-8 py-5 flex flex-col sm:flex-row sm:items-center gap-4 group hover:bg-sunset-coffee/[0.02] lux-transition">
                            <!-- Date column -->
                            <div class="flex-shrink-0 w-28 text-center bg-sunset-coffee/5 rounded-xl p-3 border border-sunset-coffee/10">
                                <p class="text-lg font-bold text-sunset-coffee leading-tight">{{ $cita->fecha->format('d') }}</p>
                                <p class="text-[10px] font-semibold text-sunset-coffee/50 uppercase tracking-widest">{{ $cita->fecha->format('M Y') }}</p>
                                <p class="text-xs text-sc-info font-semibold mt-1">{{ $cita->fecha->format('H:i') }}</p>
                            </div>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-widest border {{ $citaBadge[0] }}">{{ $citaBadge[1] }}</span>
                                    <span class="text-[10px] text-sunset-coffee/30 tracking-widest">{{ $cita->created_at->diffForHumans() }}</span>
                                </div>
                                @if($cita->descripcion)
                                    <p class="text-sm text-sunset-coffee/70 leading-relaxed">{{ $cita->descripcion }}</p>
                                @else
                                    <p class="text-sm text-sunset-coffee/30 italic">Sin descripción</p>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="flex-shrink-0 flex items-center gap-2">
                                <select wire:change="updateCitaEstado({{ $cita->id }}, $event.target.value)" class="text-[10px] border-sunset-coffee/10 rounded-lg bg-sunset-coffee/5 focus:ring-1 focus:ring-sc-primary text-sunset-coffee font-semibold lux-transition">
                                    <option value="pendiente"  {{ $cita->estado === 'pendiente'  ? 'selected' : '' }}>Pendiente</option>
                                    <option value="realizada"  {{ $cita->estado === 'realizada'  ? 'selected' : '' }}>Realizada</option>
                                    <option value="cancelada"  {{ $cita->estado === 'cancelada'  ? 'selected' : '' }}>Cancelada</option>
                                </select>
                                <button onclick="confirm('¿Eliminar esta cita?') || event.stopImmediatePropagation()" wire:click="deleteCita({{ $cita->id }})" class="p-2 text-sc-danger hover:bg-rose-50 rounded-lg lux-transition opacity-0 group-hover:opacity-100" title="Eliminar">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Modal: Nueva Cita -->
            <x-modal name="cita-form" :show="$errors->hasAny(['citaFecha','citaDescripcion','citaEstado'])" focusable>
                <form wire:submit="saveCita" class="p-6">
                    <h2 class="text-lg font-semibold text-sunset-coffee mb-1">Agendar Nueva Cita</h2>
                    <p class="text-xs text-sunset-coffee/40 mb-6">{{ $cliente->nombre }}</p>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="citaFecha" value="Fecha y Hora" />
                                <x-text-input id="citaFecha" type="datetime-local" class="mt-1 block w-full" wire:model="citaFecha" />
                                <x-input-error :messages="$errors->get('citaFecha')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="citaEstado" value="Estado" />
                                <select id="citaEstado" wire:model="citaEstado" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                    <option value="pendiente">Pendiente</option>
                                    <option value="realizada">Realizada</option>
                                    <option value="cancelada">Cancelada</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <x-input-label for="citaDescripcion" value="Descripción / Motivo" />
                            <textarea id="citaDescripcion" wire:model="citaDescripcion" rows="3" placeholder="Ej. Visita a casa muestra, seguimiento de oferta..." class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
                            <x-input-error :messages="$errors->get('citaDescripcion')" class="mt-1" />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            Cancelar
                        </x-secondary-button>
                        <x-primary-button type="submit">
                            Agendar Cita
                        </x-primary-button>
                    </div>
                </form>
            </x-modal>
        </div>

        <!-- Notas Tab -->
        <div x-show="$wire.activeTab === 'notas'" x-transition class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sutil border border-sunset-coffee/10 overflow-hidden">

                <!-- Header -->
                <div class="px-8 py-5 border-b border-sunset-coffee/10 flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Notas</h3>
                        <span class="text-[10px] font-bold text-sunset-coffee/30 uppercase tracking-widest">{{ $cliente->notas->count() }} {{ $cliente->notas->count() === 1 ? 'nota' : 'notas' }}</span>
                    </div>
                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'nota-form')">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Nueva Nota
                    </x-primary-button>
                </div>

                <!-- Notes list -->
                @if($cliente->notas->isEmpty())
                    <div class="py-16 text-center">
                        <svg class="h-10 w-10 text-sunset-coffee/20 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <p class="text-sm text-sunset-coffee/40 italic">No hay notas registradas.</p>
                    </div>
                @else
                    <div class="divide-y divide-sunset-coffee/10">
                        @foreach($cliente->notas as $nota)
                        <div class="group px-8 py-5 flex gap-4 hover:bg-sunset-coffee/[0.02] lux-transition">
                            <!-- Avatar / timestamp column -->
                            <div class="flex-shrink-0 w-14 text-center">
                                <div class="h-9 w-9 rounded-full bg-sunset-coffee/10 flex items-center justify-center mx-auto">
                                    <svg class="h-4 w-4 text-sunset-coffee/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-semibold text-sunset-coffee/30 uppercase tracking-widest mb-1.5">
                                    {{ $nota->created_at->format('d M Y') }} &middot; {{ $nota->created_at->format('H:i') }}
                                    <span class="normal-case font-normal ml-1">({{ $nota->created_at->diffForHumans() }})</span>
                                </p>
                                <p class="text-sm text-sunset-coffee/80 leading-relaxed whitespace-pre-line">{{ $nota->contenido }}</p>
                            </div>
                            <!-- Delete -->
                            <div class="flex-shrink-0 opacity-0 group-hover:opacity-100 lux-transition">
                                <button onclick="confirm('¿Eliminar esta nota?') || event.stopImmediatePropagation()" wire:click="deleteNota({{ $nota->id }})" class="p-2 text-sc-danger hover:bg-rose-50 rounded-lg lux-transition" title="Eliminar">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Modal: Nueva Nota -->
            <x-modal name="nota-form" :show="$errors->has('notaContenido')" focusable>
                <form wire:submit="saveNota" class="p-6">
                    <h2 class="text-lg font-semibold text-sunset-coffee mb-1">Nueva Nota</h2>
                    <p class="text-xs text-sunset-coffee/40 mb-4">{{ $cliente->nombre }}</p>

                    <div>
                        <x-input-label for="notaContenidoModal" value="Nota" />
                        <textarea
                            id="notaContenidoModal"
                            wire:model="notaContenido"
                            rows="6"
                            placeholder="Escribe aquí la nota del cliente..."
                            class="mt-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-sm resize-none"
                        ></textarea>
                        <x-input-error :messages="$errors->get('notaContenido')" class="mt-1" />
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            Cancelar
                        </x-secondary-button>
                        <x-primary-button type="submit">
                            <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Guardar Nota
                        </x-primary-button>
                    </div>
                </form>
            </x-modal>
        </div>

        <!-- Docs Tab -->
        <div x-show="$wire.activeTab === 'docs'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Repositorio de Documentos</h3>
                    <label class="cursor-pointer bg-sc-info text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-sc-info shadow-lg shadow-sc-info/20 lux-transition">
                        Subir Documentos
                        <input type="file" wire:model="docFiles" multiple class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($cliente->media->where('collection', 'documentos') as $media)
                        <div class="group relative bg-sunset-coffee/5 p-4 rounded-xl border border-sunset-coffee/10 hover:border-sc-primary lux-transition">
                            <div class="flex flex-col items-center text-center space-y-2">
                                <svg class="h-10 w-10 text-sc-primary/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-[10px] font-semibold text-sunset-coffee truncate w-full" title="{{ $media->file_name }}">
                                    {{ $media->file_name }}
                                </p>
                                <a href="{{ Storage::url($media->file_path) }}" target="_blank" class="text-[9px] text-sc-primary hover:underline">Ver / Descargar</a>
                            </div>
                            <button wire:click="deleteMedia({{ $media->id }})" class="absolute top-1 right-1 h-6 w-6 bg-white text-sc-danger rounded-full shadow-lg opacity-0 group-hover:opacity-100 lux-transition hover:bg-sc-danger hover:text-white border border-sunset-coffee/10">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-sm text-sunset-coffee/40 italic">No hay documentos cargados.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Photos Tab -->
        <div x-show="$wire.activeTab === 'fotos'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Galería de Fotos</h3>
                    <label class="cursor-pointer bg-sc-info text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-sc-info shadow-lg shadow-sc-info/20 lux-transition">
                        Añadir Fotos
                        <input type="file" wire:model="photoFiles" multiple accept="image/*" class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @forelse($cliente->media->where('collection', 'fotos') as $media)
                        <div class="group relative aspect-square rounded-xl overflow-hidden border border-sunset-coffee/10 hover:border-sc-primary lux-transition">
                            <img src="{{ Storage::url($media->file_path) }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 lux-transition flex items-center justify-center space-x-2">
                                <a href="{{ Storage::url($media->file_path) }}" target="_blank" class="p-2 bg-white/20 rounded-lg text-white hover:bg-white/40"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                                <button wire:click="deleteMedia({{ $media->id }})" class="p-2 bg-sc-danger rounded-lg text-white hover:bg-red-700 shadow-lg"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-sm text-sunset-coffee/40 italic">No hay fotos en la galería.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
