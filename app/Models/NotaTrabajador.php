<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaTrabajador extends Model
{
    protected $fillable = [
        'trabajador_obra_id',
        'contenido',
    ];

    public function trabajador()
    {
        return $this->belongsTo(TrabajadorObra::class, 'trabajador_obra_id');
    }
}
