<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leito extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'ala',
        'tipo',
        'status',
        'equipamentos',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function internacoes()
    {
        return $this->hasMany(Internacao::class);
    }

    public function transferenciasOrigem()
    {
        return $this->hasMany(Transferencia::class, 'leito_origem_id');
    }

    public function transferenciasDestino()
    {
        return $this->hasMany(Transferencia::class, 'leito_destino_id');
    }
}

