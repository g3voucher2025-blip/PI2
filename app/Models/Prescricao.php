<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescricao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'prescricoes';

    protected $fillable = [
        'paciente_id',
        'medico_id',
        'internacao_id',
        'data_prescricao',
        'tipo',
        'observacoes',
        'status',
    ];

    protected $casts = [
        'data_prescricao' => 'date',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function internacao()
    {
        return $this->belongsTo(Internacao::class);
    }

    public function itens()
    {
        return $this->hasMany(PrescricaoItem::class);
    }
}

