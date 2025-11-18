<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescricaoItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescricao_id',
        'medicamento_id',
        'posologia',
        'via_administracao',
        'quantidade',
        'frequencia_dias',
        'duracao_dias',
        'observacoes',
        'status',
    ];

    public function prescricao()
    {
        return $this->belongsTo(Prescricao::class);
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }

    public function aplicacoes()
    {
        return $this->hasMany(AplicacaoMedicacao::class);
    }
}

