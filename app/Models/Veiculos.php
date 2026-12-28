<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculos extends Model
{
    protected $fillable = [
        'oficina_id',
        'cliente_id',
        'marca',
        'modelo',
        'placa',
        'ano',
        'cor',
        'km',
    ];

    public function cliente()
    {
        return $this->belongsTo(Clientes::class, 'cliente_id');
    }
}
