<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Atendimento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'atendimentos';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'agendamento_id',
        'convenio_id',
        'data_atendimento',
        'queixa_principal',
        'anamnese',
        'exame_fisico',
        'cid',
        'conduta',
        'tipo',
        'status',
    ];

    protected $casts = [
        'data_atendimento' => 'datetime',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profissional()
    {
        return $this->belongsTo(User::class, 'profissional_id');
    }

    public function agendamento()
    {
        return $this->belongsTo(Agendamento::class);
    }

    public function convenio()
    {
        return $this->belongsTo(Convenio::class);
    }

    public function procedimentos()
    {
        return $this->belongsToMany(Procedimento::class, 'atendimento_procedimentos')
            ->withPivot('quantidade', 'valor_unitario', 'valor_total')
            ->withTimestamps();
    }

    public function faturas()
    {
        return $this->hasMany(Fatura::class);
    }

    public function triagem()
    {
        return $this->hasOne(Triagem::class);
    }
}

