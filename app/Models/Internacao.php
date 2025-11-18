<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Internacao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'internacoes';

    protected $fillable = [
        'paciente_id',
        'leito_id',
        'medico_responsavel_id',
        'data_internacao',
        'data_alta',
        'diagnostico',
        'cid',
        'observacoes',
        'status',
    ];

    protected $casts = [
        'data_internacao' => 'datetime',
        'data_alta' => 'datetime',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function leito()
    {
        return $this->belongsTo(Leito::class);
    }

    public function medicoResponsavel()
    {
        return $this->belongsTo(User::class, 'medico_responsavel_id');
    }

    public function transferencias()
    {
        return $this->hasMany(Transferencia::class);
    }

    public function prescricoes()
    {
        return $this->hasMany(Prescricao::class);
    }

    public function faturas()
    {
        return $this->hasMany(Fatura::class);
    }
}

