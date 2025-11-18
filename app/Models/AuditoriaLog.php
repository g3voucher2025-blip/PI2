<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditoriaLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'acao',
        'modelo',
        'modelo_id',
        'dados_anteriores',
        'dados_novos',
        'ip_address',
        'user_agent',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}

