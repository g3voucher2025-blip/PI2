<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Triagem extends Model
{
    use HasFactory;

    protected $table = 'triagens';

    protected $fillable = [
        'paciente_id',
        'enfermeiro_id',
        'classificacao_risco',
        'queixa_principal',
        'sinais_vitais',
        'observacoes',
        'data_triagem',
        'atendimento_id',
    ];

    protected $casts = [
        'sinais_vitais' => 'array',
        'data_triagem' => 'datetime',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function enfermeiro()
    {
        return $this->belongsTo(User::class, 'enfermeiro_id');
    }

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class);
    }
}

