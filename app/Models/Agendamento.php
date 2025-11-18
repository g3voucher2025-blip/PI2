<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agendamento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'agendamentos';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'convenio_id',
        'data_hora',
        'tipo',
        'sala',
        'status',
        'observacoes',
        'encaixe',
        'agendado_por',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'encaixe' => 'boolean',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profissional()
    {
        return $this->belongsTo(User::class, 'profissional_id');
    }

    public function convenio()
    {
        return $this->belongsTo(Convenio::class);
    }

    public function agendadoPor()
    {
        return $this->belongsTo(User::class, 'agendado_por');
    }

    public function atendimento()
    {
        return $this->hasOne(Atendimento::class);
    }

    public function exame()
    {
        return $this->hasOne(Exame::class);
    }

    public function telemedicina()
    {
        return $this->hasOne(TelemedicinaConsulta::class);
    }
}

