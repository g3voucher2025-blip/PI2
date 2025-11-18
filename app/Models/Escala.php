<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escala extends Model
{
    use HasFactory;

    protected $fillable = [
        'profissional_id',
        'data',
        'hora_inicio',
        'hora_fim',
        'tipo',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'data' => 'date',
        'ativo' => 'boolean',
    ];

    public function profissional()
    {
        return $this->belongsTo(User::class, 'profissional_id');
    }
}

