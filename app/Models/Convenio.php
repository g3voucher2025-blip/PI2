<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Convenio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'convenios';

    protected $fillable = [
        'nome',
        'cnpj',
        'codigo_ans',
        'telefone',
        'email',
        'endereco',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function pacientes()
    {
        return $this->belongsToMany(Paciente::class, 'paciente_convenios')
            ->withPivot('numero_carteirinha', 'plano', 'validade', 'titular', 'nome_titular', 'cpf_titular', 'ativo')
            ->withTimestamps();
    }

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }

    public function faturas()
    {
        return $this->hasMany(Fatura::class);
    }
}

