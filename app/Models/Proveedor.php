<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Proveedor extends Model
{
    protected $fillable = [
        'nombre',
        'empresa',
        'correo',
        'telefono',
        'ciudad',
        'descripcion',
        'estado',
        'comentarios',
    ];

    public function notas()
    {
        return $this->hasMany(NotaProveedor::class)->latest();
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
