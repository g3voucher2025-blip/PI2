<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procedimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_tuss',
        'nome',
        'descricao',
        'tipo',
        'valor',
        'ativo',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    public function atendimentos()
    {
        return $this->belongsToMany(Atendimento::class, 'atendimento_procedimentos')
            ->withPivot('quantidade', 'valor_unitario', 'valor_total')
            ->withTimestamps();
    }
}

