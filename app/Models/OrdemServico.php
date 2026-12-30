<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdemServico extends Model
{
    protected $table = 'ordens_servico';

    protected $fillable = [
        'oficina_id', 'cliente_id', 'veiculo_id', 'status', 'data_entrada',
        'data_previsao', 'descricao', 'desconto', 'forma_pagamento', 'observacao',
    ];

    protected $casts = [
        'data_entrada' => 'date:Y-m-d',
        'data_previsao' => 'date:Y-m-d',
        'desconto' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Clientes::class, 'cliente_id');
    }

    public function veiculo(): BelongsTo
    {
        return $this->belongsTo(Veiculos::class, 'veiculo_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemOrdemServico::class, 'ordem_servico_id');
    }
}
