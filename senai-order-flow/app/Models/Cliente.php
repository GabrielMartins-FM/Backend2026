<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'razao_social',
        'cnpj',
        'email',
        'telefone'
    ];

    public function perfilFinanceiro(): HasOne
    {
        return $this->hasOne(PerfilFinanceiro::class);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}