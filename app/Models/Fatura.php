<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fatura extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'faturas';

    protected $fillable = [
        'atendimento_id',
        'internacao_id',
        'convenio_id',
        'paciente_id',
        'numero_guia',
        'tipo_guia',
        'data_autorizacao',
        'senha_autorizacao',
        'status',
        'valor_total',
        'observacoes',
        'arquivo_xml_tiss',
    ];

    protected $casts = [
        'data_autorizacao' => 'date',
        'valor_total' => 'decimal:2',
    ];

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class);
    }

    public function internacao()
    {
        return $this->belongsTo(Internacao::class);
    }

    public function convenio()
    {
        return $this->belongsTo(Convenio::class);
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function glosas()
    {
        return $this->hasMany(Glosa::class);
    }

    public function movimentacoesFinanceiras()
    {
        return $this->hasMany(FinanceiroMovimentacao::class);
    }
}

