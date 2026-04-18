<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaVendedor extends Model
{
    protected $fillable = [
        'vendedor_id',
        'contenido',
    ];

    public function vendedor()
    {
        return $this->belongsTo(Vendedor::class);
    }
}
