<?php

use Livewire\Volt\Component;
use App\Models\Proveedor;
use App\Models\NotaProveedor;
use App\Models\Media;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public Proveedor $proveedor;
    public $docFiles = [];
    public $photoFiles = [];
    public $activeTab = 'info';

    // Inline edit state
    public $nombre;
    public $empresa;
    public $correo;
    public $telefono;
    public $ciudad;
    public $descripcion;
    public $estado;
    public $comentarios;

    // Notas form
    public $notaContenido = '';

    public function mount(Proveedor $proveedor)
    {
        $this->proveedor = $proveedor;
        $this->nombre = $proveedor->nombre;
        $this->empresa = $proveedor->empresa;
        $this->correo = $proveedor->correo;
        $this->telefono = $proveedor->telefono;
        $this->ciudad = $proveedor->ciudad;
        $this->descripcion = $proveedor->descripcion;
        $this->estado = $proveedor->estado;
        $this->comentarios = $proveedor->comentarios;
    }

    public function updateField($field)
    {
        $this->validate([
            'nombre'      => 'required|string|max:255',
            'empresa'     => 'nullable|string|max:255',
            'correo'      => 'nullable|email|max:255',
            'telefono'    => 'nullable|string|max:20',
            'ciudad'      => 'nullable|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'estado'      => 'required|in:activo,inactivo,pendiente',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        $this->proveedor->update([
            $field => $this->$field
        ]);

        $this->dispatch('notify', 'Campo actualizado');
    }

    public function saveNota()
    {
        $this->validate([
            'notaContenido' => 'required|string|min:3|max:2000',
        ]);

        $this->proveedor->notas()->create([
            'contenido' => $this->notaContenido,
        ]);

        $this->notaContenido = '';
        $this->proveedor->load('notas');
        $this->dispatch('close-modal', 'nota-form');
        $this->dispatch('notify', 'Nota guardada');
    }

    public function deleteNota($id)
    {
        NotaProveedor::findOrFail($id)->delete();
        $this->proveedor->load('notas');
        $this->dispatch('notify', 'Nota eliminada');
    }

    public function updatedDocFiles()
    {
        $this->validate([
            'docFiles.*' => 'required|max:10240', // 10MB
        ]);

        foreach ($this->docFiles as $file) {
            $path = $file->store('proveedores/documentos', 'public');
            $this->proveedor->media()->create([
                'file_path'  => $path,
                'file_name'  => $file->getClientOriginalName(),
                'collection' => 'documentos',
                'mime_type'  => $file->getMimeType(),
                'size'       => $file->getSize(),
            ]);
        }

        $this->docFiles = [];
        $this->proveedor->load('media');
        $this->dispatch('notify', 'Documentos subidos');
    }

    public function updatedPhotoFiles()
    {
        $this->validate([
            'photoFiles.*' => 'image|max:5120', // 5MB
        ]);

        foreach ($this->photoFiles as $file) {
            $path = $file->store('proveedores/galeria', 'public');
            $this->proveedor->media()->create([
                'file_path'  => $path,
                'file_name'  => $file->getClientOriginalName(),
                'collection' => 'galeria',
                'mime_type'  => $file->getMimeType(),
                'size'       => $file->getSize(),
            ]);
        }

        $this->photoFiles = [];
        $this->proveedor->load('media');
        $this->dispatch('notify', 'Imágenes subidas');
    }

    public function deleteMedia($id)
    {
        $media = Media::findOrFail($id);
        Storage::disk('public')->delete($media->file_path);
        $media->delete();
        $this->proveedor->load('media');
        $this->dispatch('notify', 'Archivo eliminado');
    }
}; ?>

<div class="space-y-6 animate-fade-in">
    <!-- Tab Navigation -->
    <div class="flex items-center space-x-1 bg-white p-1 rounded-2xl shadow-sutil border border-sunset-coffee/10">
        <button wire:click="$set('activeTab', 'info')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-widest lux-transition {{ $activeTab === 'info' ? 'bg-sunset-coffee text-white shadow-lg' : 'text-sunset-coffee/40 hover:bg-sunset-coffee/5' }}">
            Información
        </button>
        <button wire:click="$set('activeTab', 'notas')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-widest lux-transition relative {{ $activeTab === 'notas' ? 'bg-sunset-coffee text-white shadow-lg' : 'text-sunset-coffee/40 hover:bg-sunset-coffee/5' }}">
            Notas
            @if($proveedor->notas->count() > 0)
                <span class="ml-2 bg-sc-primary text-white text-[9px] px-1.5 py-0.5 rounded-full">{{ $proveedor->notas->count() }}</span>
            @endif
        </button>
        <button wire:click="$set('activeTab', 'docs')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-widest lux-transition {{ $activeTab === 'docs' ? 'bg-sunset-coffee text-white shadow-lg' : 'text-sunset-coffee/40 hover:bg-sunset-coffee/5' }}">
            Documentos
        </button>
        <button wire:click="$set('activeTab', 'gallery')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-widest lux-transition {{ $activeTab === 'gallery' ? 'bg-sunset-coffee text-white shadow-lg' : 'text-sunset-coffee/40 hover:bg-sunset-coffee/5' }}">
            Galería
        </button>
    </div>

    <!-- Tab Content -->
    <div class="space-y-6">
        <!-- Info Tab -->
        <div x-show="$wire.activeTab === 'info'" x-transition class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                    <h3 class="text-xs font-semibold text-sunset-coffee/40 uppercase tracking-[0.2em] mb-8">Datos del Proveedor</h3>
                    
                    <div class="space-y-8">
                        <div>
                            <x-input-label for="nombre" value="Nombre del Contacto" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <input type="text" wire:model="nombre" wire:blur="updateField('nombre')" class="w-full text-xl font-semibold text-sunset-coffee border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent lux-transition">
                            <x-input-error :messages="$errors->get('nombre')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="empresa" value="Empresa" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <input type="text" wire:model="empresa" wire:blur="updateField('empresa')" placeholder="Nombre de la empresa" class="w-full text-lg text-sunset-coffee border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent lux-transition">
                            <x-input-error :messages="$errors->get('empresa')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="descripcion" value="Productos / Servicios que ofrece" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <textarea wire:model="descripcion" wire:blur="updateField('descripcion')" rows="3" placeholder="Describe los productos o servicios..." class="w-full text-sm text-sunset-coffee/70 border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent resize-none lux-transition"></textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="comentarios" value="Comentarios Internos" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <textarea wire:model="comentarios" wire:blur="updateField('comentarios')" rows="3" placeholder="Notas adicionales sobre este proveedor..." class="w-full text-sm text-sunset-coffee/60 border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent resize-none italic lux-transition"></textarea>
                            <x-input-error :messages="$errors->get('comentarios')" class="mt-1" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                    <h3 class="text-xs font-semibold text-sunset-coffee/40 uppercase tracking-[0.2em] mb-8">Contacto y Estado</h3>
                    
                    <div class="space-y-6">
                        <div>
                            <x-input-label value="Estado" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-3" />
                            <select wire:model="estado" wire:change="updateField('estado')" class="w-full px-4 py-2 border border-sunset-coffee/10 rounded-xl text-sm font-semibold focus:border-sc-primary focus:ring-sc-primary">
                                <option value="activo">Activo</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label value="Correo" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-sunset-coffee/20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <input type="email" wire:model="correo" wire:blur="updateField('correo')" class="flex-1 text-sm text-sunset-coffee font-semibold border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent">
                            </div>
                        </div>

                        <div>
                            <x-input-label value="Teléfono" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-sunset-coffee/20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1c-8.284 0-15-6.716-15-15V5z"/></svg>
                                <input type="text" wire:model="telefono" wire:blur="updateField('telefono')" class="flex-1 text-sm text-sunset-coffee font-semibold border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent">
                            </div>
                        </div>

                        <div>
                            <x-input-label value="Ciudad" class="text-[10px] uppercase tracking-widest text-sunset-coffee/40 mb-2" />
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-sunset-coffee/20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <input type="text" wire:model="ciudad" wire:blur="updateField('ciudad')" class="flex-1 text-sm text-sunset-coffee font-semibold border-transparent focus:border-sc-primary focus:ring-0 p-0 bg-transparent">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notas Tab -->
        <div x-show="$wire.activeTab === 'notas'" x-transition class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sutil border border-sunset-coffee/10 overflow-hidden">
                <!-- Header -->
                <div class="px-8 py-5 border-b border-sunset-coffee/10 flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Historial de Notas</h3>
                        <span class="text-[10px] font-bold text-sunset-coffee/30 uppercase tracking-widest">{{ $proveedor->notas->count() }} notas registradas</span>
                    </div>
                    <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'nota-form')">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Nueva Nota
                    </x-primary-button>
                </div>

                <!-- Notes List -->
                @forelse($proveedor->notas as $nota)
                <div class="group px-8 py-5 flex gap-4 hover:bg-sunset-coffee/[0.02] lux-transition border-b border-sunset-coffee/5 last:border-0">
                    <div class="flex-shrink-0 w-14 text-center">
                        <div class="h-9 w-9 rounded-full bg-sunset-coffee/10 flex items-center justify-center mx-auto">
                            <svg class="h-4 w-4 text-sunset-coffee/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-semibold text-sunset-coffee/30 uppercase tracking-widest mb-1.5">
                            {{ $nota->created_at->format('d M Y') }} &middot; {{ $nota->created_at->format('H:i') }}
                            <span class="normal-case font-normal ml-1">({{ $nota->created_at->diffForHumans() }})</span>
                        </p>
                        <p class="text-sm text-sunset-coffee/80 leading-relaxed whitespace-pre-line">{{ $nota->contenido }}</p>
                    </div>
                    <div class="flex-shrink-0 opacity-0 group-hover:opacity-100 lux-transition">
                        <button onclick="confirm('¿Eliminar esta nota?') || event.stopImmediatePropagation()" wire:click="deleteNota({{ $nota->id }})" class="p-2 text-sc-danger hover:bg-rose-50 rounded-lg lux-transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="py-16 text-center">
                    <p class="text-sm text-sunset-coffee/30 italic">No hay notas para este proveedor.</p>
                </div>
                @endforelse
            </div>

            <!-- Modal: Nueva Nota -->
            <x-modal name="nota-form" :show="$errors->has('notaContenido')" focusable>
                <form wire:submit="saveNota" class="p-6">
                    <h2 class="text-lg font-semibold text-sunset-coffee mb-1">Nueva Nota</h2>
                    <p class="text-xs text-sunset-coffee/40 mb-4">{{ $proveedor->nombre }}</p>

                    <div>
                        <x-input-label for="notaContenidoModal" value="Nota" />
                        <textarea
                            id="notaContenidoModal"
                            wire:model="notaContenido"
                            rows="6"
                            placeholder="Escribe aquí la nota..."
                            class="mt-2 block w-full border-gray-300 focus:border-sc-primary focus:ring-sc-primary rounded-xl shadow-sm text-sm resize-none"
                        ></textarea>
                        <x-input-error :messages="$errors->get('notaContenido')" class="mt-1" />
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                        <x-primary-button type="submit">Guardar Nota</x-primary-button>
                    </div>
                </form>
            </x-modal>
        </div>

        <!-- Docs Tab -->
        <div x-show="$wire.activeTab === 'docs'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Repositorio de Documentos</h3>
                    <label class="cursor-pointer bg-sc-info text-white px-4 py-2 rounded-lg text-xs font-bold hover:shadow-lg lux-transition flex items-center">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
                        </svg>
                        Subir Documentos
                        <input type="file" wire:model="docFiles" multiple class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($proveedor->media->where('collection', 'documentos') as $media)
                        <div class="group relative bg-sunset-coffee/5 p-4 rounded-xl border border-sunset-coffee/10 hover:border-sc-primary lux-transition">
                            <div class="flex flex-col items-center text-center space-y-2">
                                <svg class="h-10 w-10 text-sc-primary/60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-[10px] font-semibold text-sunset-coffee truncate w-full" title="{{ $media->file_name }}">{{ $media->file_name }}</p>
                                <a href="{{ Storage::url($media->file_path) }}" target="_blank" class="text-[9px] text-sc-primary hover:underline font-bold uppercase tracking-widest">Descargar</a>
                            </div>
                            <button wire:click="deleteMedia({{ $media->id }})" class="absolute top-1 right-1 h-6 w-6 bg-white text-sc-danger rounded-full shadow-lg opacity-0 group-hover:opacity-100 lux-transition hover:bg-sc-danger hover:text-white border border-sunset-coffee/10">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center text-sm text-sunset-coffee/20 italic">No hay documentos cargados.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Gallery Tab -->
        <div x-show="$wire.activeTab === 'gallery'" x-transition class="space-y-6">
            <div class="bg-white p-8 rounded-2xl shadow-sutil border border-sunset-coffee/10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xs font-semibold text-sunset-coffee/50 uppercase tracking-[0.2em]">Galería de Imágenes</h3>
                    <label class="cursor-pointer bg-sc-primary text-white px-4 py-2 rounded-lg text-xs font-bold hover:shadow-lg lux-transition flex items-center">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4v16m8-8H4" />
                        </svg>
                        Subir Fotos
                        <input type="file" wire:model="photoFiles" multiple accept="image/*" class="hidden">
                    </label>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse($proveedor->media->where('collection', 'galeria') as $media)
                        <div class="group relative aspect-square rounded-2xl overflow-hidden border border-sunset-coffee/10 shadow-sm hover:shadow-xl lux-transition">
                            <img src="{{ Storage::url($media->file_path) }}" class="h-full w-full object-cover group-hover:scale-110 lux-transition">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 lux-transition flex items-end p-4">
                                <button wire:click="deleteMedia({{ $media->id }})" class="text-white hover:text-sc-danger lux-transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center text-sm text-sunset-coffee/20 italic">No hay imágenes en la galería.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
