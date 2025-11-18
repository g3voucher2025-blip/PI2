<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinanceiroMovimentacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'categoria',
        'descricao',
        'valor',
        'data_vencimento',
        'data_pagamento',
        'status',
        'convenio_id',
        'fatura_id',
        'observacoes',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_vencimento' => 'date',
        'data_pagamento' => 'date',
    ];

    public function convenio()
    {
        return $this->belongsTo(Convenio::class);
    }

    public function fatura()
    {
        return $this->belongsTo(Fatura::class);
    }
}

