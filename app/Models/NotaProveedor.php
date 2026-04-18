<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaProveedor extends Model
{
    protected $table = 'nota_proveedors';

    protected $fillable = [
        'proveedor_id',
        'contenido',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
}
