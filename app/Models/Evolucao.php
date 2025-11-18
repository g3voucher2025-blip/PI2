<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evolucao extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'evolucoes';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'evolucao',
        'tipo',
        'sinais_vitais',
    ];

    protected $casts = [
        'sinais_vitais' => 'array',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profissional()
    {
        return $this->belongsTo(User::class, 'profissional_id');
    }
}

