<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstoqueMovimentacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'tipo',
        'quantidade',
        'lote',
        'validade',
        'motivo',
        'usuario_id',
        'prescricao_id',
        'atendimento_id',
    ];

    protected $casts = [
        'validade' => 'date',
    ];

    public function produto()
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function prescricao()
    {
        return $this->belongsTo(Prescricao::class);
    }

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class);
    }
}

