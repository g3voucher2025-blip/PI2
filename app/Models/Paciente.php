<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditavel;

class Paciente extends Model
{
    use HasFactory, SoftDeletes, Auditavel;

    protected $fillable = [
        'codigo_paciente',
        'nome_completo',
        'cpf',
        'rg',
        'data_nascimento',
        'sexo',
        'telefone',
        'celular',
        'email',
        'cep',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'nome_mae',
        'nome_pai',
        'estado_civil',
        'profissao',
        'nacionalidade',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'ativo' => 'boolean',
    ];

    public function prontuario()
    {
        return $this->hasOne(Prontuario::class);
    }

    public function evolucoes()
    {
        return $this->hasMany(Evolucao::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function convenios()
    {
        return $this->belongsToMany(Convenio::class, 'paciente_convenios')
            ->withPivot('numero_carteirinha', 'plano', 'validade', 'titular', 'nome_titular', 'cpf_titular', 'ativo')
            ->withTimestamps();
    }

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }

    public function internacoes()
    {
        return $this->hasMany(Internacao::class);
    }

    public function prescricoes()
    {
        return $this->hasMany(Prescricao::class);
    }

    public function exames()
    {
        return $this->hasMany(Exame::class);
    }

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class);
    }

    public function triagens()
    {
        return $this->hasMany(Triagem::class);
    }

    public function faturas()
    {
        return $this->hasMany(Fatura::class);
    }
}

