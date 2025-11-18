<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transferencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'internacao_id',
        'leito_origem_id',
        'leito_destino_id',
        'data_transferencia',
        'motivo',
        'transferido_por',
    ];

    protected $casts = [
        'data_transferencia' => 'datetime',
    ];

    public function internacao()
    {
        return $this->belongsTo(Internacao::class);
    }

    public function leitoOrigem()
    {
        return $this->belongsTo(Leito::class, 'leito_origem_id');
    }

    public function leitoDestino()
    {
        return $this->belongsTo(Leito::class, 'leito_destino_id');
    }

    public function transferidoPor()
    {
        return $this->belongsTo(User::class, 'transferido_por');
    }
}

