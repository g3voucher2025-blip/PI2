<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exame extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exames';

    protected $fillable = [
        'paciente_id',
        'solicitado_por',
        'agendamento_id',
        'tipo',
        'nome_exame',
        'observacoes_solicitacao',
        'status',
        'data_solicitacao',
        'data_coleta',
        'data_resultado',
        'resultado',
        'arquivo_laudo',
        'arquivo_dicom',
        'realizado_por',
    ];

    protected $casts = [
        'data_solicitacao' => 'datetime',
        'data_coleta' => 'datetime',
        'data_resultado' => 'datetime',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function solicitadoPor()
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }

    public function realizadoPor()
    {
        return $this->belongsTo(User::class, 'realizado_por');
    }

    public function agendamento()
    {
        return $this->belongsTo(Agendamento::class);
    }
}

