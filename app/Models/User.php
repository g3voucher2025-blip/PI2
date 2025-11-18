<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'rg',
        'telefone',
        'data_nascimento',
        'sexo',
        'crm',
        'coren',
        'especialidade',
        'ativo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'data_nascimento' => 'date',
        'ativo' => 'boolean',
        'password' => 'hashed',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class, 'profissional_id');
    }

    public function evolucoes()
    {
        return $this->hasMany(Evolucao::class, 'profissional_id');
    }

    public function prescricoes()
    {
        return $this->hasMany(Prescricao::class, 'medico_id');
    }

    public function escalas()
    {
        return $this->hasMany(Escala::class, 'profissional_id');
    }
}

