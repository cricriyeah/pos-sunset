<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrabajadorObra extends Model
{
    protected $fillable = [
        'nombre',
        'oficio',
        'telefono',
        'estado',
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function notas()
    {
        return $this->hasMany(NotaTrabajador::class)->latest();
    }
}
