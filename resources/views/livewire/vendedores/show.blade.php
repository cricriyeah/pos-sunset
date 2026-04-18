<?php

use Livewire\Volt\Component;
use App\Models\Vendedor;
use App\Models\NotaVendedor;
use App\Models\Media;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public Vendedor $vendedor;
    public $docFiles = [];
    public $photoFiles = [];
    public $activeTab = 'info';

    // Inline edit state
    public $nombre;
    public $correo;
    public $telefono;
    public $estado;
    public $notaContenido;

    public function mount(Vendedor $vendedor)
    {
        $this->vendedor = $vendedor;
        $this->nombre = $vendedor->nombre;
        $this->correo = $vendedor->correo;
        $this->telefono = $vendedor->telefono;
        $this->estado = $vendedor->estado;
    }

    public function updateField($field)
    {
        $this->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:vendedors,correo,' . $this->vendedor->id,
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:postulante,capacitacion,activo,inactivo',
        ]);

        $this->vendedor->update([
            $field => $this->$field
        ]);

        $this->dispatch('notify', 'Campo actualizado');
    }

    public function updatedDocFiles()
    {
        $this->validate([
            'docFiles.*' => 'mimes:pdf,doc,docx,xls,xlsx,txt|max:10240',
        ]);

        foreach ($this->docFiles as $file) {
            $path = $file->store('documentos', 'public');
            
            $this->vendedor->media()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'collection' => 'documentos',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        $this->docFiles = [];
        $this->vendedor->load('media');
        $this->dispatch('notify', 'Documentos subidos correctamente');
    }

    public function updatedPhotoFiles()
    {
        $this->validate([
            'photoFiles.*' => 'image|max:5120',
        ]);

        foreach ($this->photoFiles as $file) {
            $path = $file->store('fotos', 'public');
            
            $this->vendedor->media()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'collection' => 'fotos',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        $this->photoFiles = [];
        $this->vendedor->load('media');
        $this->dispatch('notify', 'Fotos añadidas correctamente');
    }

    public function deleteMedia($id)
    {
        $media = Media::findOrFail($id);
        Storage::disk('public')->delete($media->file_path);
        $media->delete();
        
        $this->vendedor->load('media');
        $this->dispatch('notify', 'Archivo eliminado');
    }

    public function saveNota()
    {
        $this->validate([
            'notaContenido' => 'required|string|min:3',
        ]);

        $this->vendedor->notas()->create([
            'contenido' => $this->notaContenido,
        ]);

        $this->notaContenido = '';
        $this->vendedor->load('notas');
        $this->dispatch('close-modal', 'nota-form');
        $this->dispatch('notify', 'Nota guardada correctamente');
    }

    public function deleteNota($id)
    {
        $this->vendedor->notas()->find($id)->delete();
        $this->vendedor->load('notas');
        $this->dispatch('notify', 'Nota eliminada');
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
                    <div class="flex items-center space-x-2">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-sunset-coffee/40">ID VENDEDOR:</span>
                        <span class="text-[10px] bg-sunset-coffee/5 px-3 py-1 rounded-md text-sunset-coffee font-semibold shadow-sm ring-1 ring-sunset-coffee/10 tracking-widest">
                            {{ $vendedor->codigo_vendedor }}
                        </span>
                    </div>
                    
                    <div class="mt-2">
                        <select wire:model.change="estado" wire:change="updateField('estado')" class="bg-sunset-cream border-none rounded-full px-4 py-1 text-xs font-semibold text-sc-primary focus:ring-1 focus:ring-sc-primary">
                            <option value="postulante">Postulante</option>
                            <option value="capacitacion">Capacitación</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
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
        <div class="flex border-t border-sunset-coffee/10 bg-sunset-coffee/[0.02] px-8">
            <button @click="$wire.activeTab = 'info'" :class="$wire.activeTab === 'info' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Información
            </button>
            <button @click="$wire.activeTab = 'docs'" :class="$wire.activeTab === 'docs' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Contratos y Reportes
            </button>
            <button @click="$wire.activeTab = 'notas'" :class="$wire.activeTab === 'notas' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition flex items-center">
                Notas
                @if($vendedor->notas->count())
                    <span class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-sunset-coffee/10 text-sunset-coffee text-[8px] font-bold">
                        {{ $vendedor->notas->count() }}
                    </span>
                @endif
            </button>
            <button @click="$wire.activeTab = 'fotos'" :class="$wire.activeTab === 'fotos' ? 'border-sc-info text-sc-info' : 'border-transparent text-sunset-coffee/40 hover:text-sunset-coffee'" class="px-6 py-4 border-b-2 font-black text-[10px] uppercase tracking-[0.2em] lux-transition">
                Identificación / Perfil
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="min-h-[400px]">
        <!-- Info Tab -->
        <div x-show="$wire.activeTab === 'info'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10 space-y-6">
                <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em] border-b border-sunset-coffee/10 pb-4">Detalles Comerciales</h3>
                
                <div class="space-y-4">
                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Correo Corporativo</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition">{{ $correo }}</p>
                        </template>
                        <template x-if="editing">
                            <input wire:model.blur="correo" x-on:keydown.enter="editing = false; $wire.updateField('correo')" x-on:click.away="editing = false" type="email" class="w-full text-sunset-coffee border-b border-sc-primary focus:outline-none bg-transparent py-1">
                        </template>
                    </div>

                    <div x-data="{ editing: false }">
                        <label class="block text-[10px] font-semibold text-sunset-coffee/40 uppercase tracking-widest mb-1">Teléfono Directo</label>
                        <template x-if="!editing">
                            <p @click="editing = true" class="text-sunset-coffee font-medium hover:text-sc-primary cursor-pointer lux-transition">{{ $telefono }}</p>
                        </template>
                        <template x-if="editing">
                            <input wire:model.blur="telefono" x-on:keydown.enter="editing = false; $wire.updateField('telefono')" x-on:click.away="editing = false" type="text" class="w-full text-sunset-coffee border-b border-sc-primary focus:outline-none bg-transparent py-1">
                        </template>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em] border-b border-sunset-coffee/10 pb-4">Historial de Ventas</h3>
                <div class="mt-6 space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="h-2 w-2 rounded-full bg-sc-info mt-1.5 shadow-lg shadow-sc-info/40"></div>
                        <div>
                            <p class="text-sm text-sunset-coffee font-semibold">Vendedor activado</p>
                            <p class="text-xs text-sunset-coffee/40">{{ $vendedor->created_at->format('d M, Y - H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Docs Tab -->
        <div x-show="$wire.activeTab === 'docs'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Contratos y Ventas</h3>
                    <label class="cursor-pointer bg-sc-info text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-sc-info shadow-lg shadow-sc-info/20 lux-transition flex items-center">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
                        </svg>
                        Subir Documentos
                        <input type="file" wire:model="docFiles" multiple class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($vendedor->media->where('collection', 'documentos') as $media)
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

        <!-- Notas Tab -->
        <div x-show="$wire.activeTab === 'notas'" x-transition class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sutil border border-sunset-coffee/10 overflow-hidden">
                <div class="px-8 py-5 border-b border-sunset-coffee/10 flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Notas del Vendedor</h3>
                        <span class="text-[10px] font-bold text-sunset-coffee/30 uppercase tracking-widest">{{ $vendedor->notas->count() }} notas</span>
                    </div>
                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'nota-form')">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
                        </svg>
                        Nueva Nota
                    </x-primary-button>
                </div>

                @if($vendedor->notas->isEmpty())
                    <div class="py-16 text-center">
                        <svg class="h-10 w-10 text-sunset-coffee/20 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <p class="text-sm text-sunset-coffee/40 italic">No hay notas registradas.</p>
                    </div>
                @else
                    <div class="divide-y divide-sunset-coffee/10">
                        @foreach($vendedor->notas as $nota)
                        <div class="group px-8 py-6 flex gap-6 hover:bg-sunset-coffee/[0.02] lux-transition">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-xl bg-sunset-coffee/5 flex items-center justify-center text-sunset-coffee/40">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-[10px] font-bold text-sunset-coffee uppercase tracking-[0.2em]">{{ $nota->created_at->format('d M, Y') }}</span>
                                        <span class="text-[10px] text-sunset-coffee/30 uppercase tracking-widest">{{ $nota->created_at->format('H:i') }}</span>
                                    </div>
                                    <button onclick="confirm('¿Eliminar esta nota?') || event.stopImmediatePropagation()" wire:click="deleteNota({{ $nota->id }})" class="opacity-0 group-hover:opacity-100 p-1.5 text-sc-danger hover:bg-rose-50 rounded-lg lux-transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                                <p class="text-sm text-sunset-coffee/70 leading-relaxed whitespace-pre-wrap">{{ $nota->contenido }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Modal: Nueva Nota -->
            <x-modal name="nota-form" :show="$errors->has('notaContenido')" focusable>
                <form wire:submit="saveNota" class="p-8">
                    <h2 class="text-xl font-semibold text-sunset-coffee">Nueva Nota</h2>
                    <p class="text-xs text-sunset-coffee/40 mt-1 mb-6">Agregar un comentario o seguimiento para {{ $nombre }}</p>

                    <div>
                        <x-input-label for="notaContenido" value="Contenido de la nota" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                        <textarea 
                            id="notaContenido" 
                            wire:model="notaContenido" 
                            rows="6" 
                            placeholder="Escribe aquí los detalles..." 
                            class="w-full rounded-2xl border-sunset-coffee/10 bg-sunset-coffee/[0.02] text-sm text-sunset-coffee focus:border-sc-primary focus:ring-sc-primary lux-transition resize-none"
                        ></textarea>
                        <x-input-error :messages="$errors->get('notaContenido')" class="mt-2" />
                    </div>

                    <div class="mt-8 flex justify-end space-x-3">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            Cancelar
                        </x-secondary-button>
                        <x-primary-button type="submit">
                            Guardar Nota
                        </x-primary-button>
                    </div>
                </form>
            </x-modal>
        </div>

        <!-- Photos Tab -->
        <div x-show="$wire.activeTab === 'fotos'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Fotos de Identificación</h3>
                    <label class="cursor-pointer bg-sc-info text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-sc-info shadow-lg shadow-sc-info/20 lux-transition flex items-center">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
                        </svg>
                        Añadir Fotos
                        <input type="file" wire:model="photoFiles" multiple accept="image/*" class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @forelse($vendedor->media->where('collection', 'fotos') as $media)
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
