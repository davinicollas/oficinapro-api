<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemOrdemServico extends Model
{
    protected $table = 'itens_ordem_servico';

    protected $fillable = ['descricao', 'tipo', 'quantidade', 'valor_unitario'];

    protected $casts = ['valor_unitario' => 'decimal:2'];

    public function ordem(): BelongsTo
    {
        return $this->belongsTo(OrdemServico::class, 'ordem_servico_id');
    }
}
