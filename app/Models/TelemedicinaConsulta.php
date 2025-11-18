<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelemedicinaConsulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'agendamento_id',
        'sala_virtual',
        'link_consulta',
        'data_inicio',
        'data_fim',
        'gravacao',
        'arquivo_gravacao',
        'status',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_fim' => 'datetime',
        'gravacao' => 'boolean',
    ];

    public function agendamento()
    {
        return $this->belongsTo(Agendamento::class);
    }
}

