<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AplicacaoMedicacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescricao_item_id',
        'enfermeiro_id',
        'data_hora_aplicacao',
        'observacoes',
    ];

    protected $casts = [
        'data_hora_aplicacao' => 'datetime',
    ];

    public function prescricaoItem()
    {
        return $this->belongsTo(PrescricaoItem::class);
    }

    public function enfermeiro()
    {
        return $this->belongsTo(User::class, 'enfermeiro_id');
    }
}

