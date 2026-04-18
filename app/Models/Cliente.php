<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'estado',
        'ciudad',
        'comentarios',
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class)->latest('fecha');
    }

    public function notas()
    {
        return $this->hasMany(Nota::class)->latest();
    }
}
