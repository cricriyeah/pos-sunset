<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendedor extends Model
{
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'codigo_vendedor',
        'estado',
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function notas()
    {
        return $this->hasMany(NotaVendedor::class)->latest();
    }

    protected static function booted()
    {
        static::creating(function ($vendedor) {
            $nombre = $vendedor->nombre ?? '';
            $initials = collect(explode(' ', $nombre))
                ->filter()
                ->map(fn($name) => strtoupper($name[0]))
                ->implode('');
            
            if (empty($initials)) {
                $initials = 'V';
            }
            
            $lastDigits = substr($vendedor->telefono ?? '', -3);
            
            $vendedor->codigo_vendedor = $initials . $lastDigits;
        });
    }
}
