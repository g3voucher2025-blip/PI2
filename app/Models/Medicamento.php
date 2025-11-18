<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'principio_ativo',
        'apresentacao',
        'fabricante',
        'codigo_barras',
        'controlado',
        'contraindicacoes',
        'interacoes',
        'ativo',
    ];

    protected $casts = [
        'controlado' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function prescricaoItens()
    {
        return $this->hasMany(PrescricaoItem::class);
    }
}

