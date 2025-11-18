<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prontuario extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'paciente_id',
        'historico_clinico',
        'alergias',
        'medicamentos_uso_continuo',
        'cirurgias_anteriores',
        'doencas_cronicas',
        'tipo_sanguineo',
        'observacoes_gerais',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}

