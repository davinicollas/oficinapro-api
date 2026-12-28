<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Clientes extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'oficina_id',
        'name',
        'telefone',
        'cpf',
        'excluido',
        'email'
    ];

    public function veiculos(): HasMany
    {
        return $this->hasMany(Veiculos::class, 'cliente_id');
    }
}
