<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstoqueProduto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'nome',
        'codigo_barras',
        'unidade_medida',
        'estoque_minimo',
        'estoque_atual',
        'valor_unitario',
        'controlado',
        'requer_receita',
        'ativo',
    ];

    protected $casts = [
        'estoque_minimo' => 'integer',
        'estoque_atual' => 'integer',
        'valor_unitario' => 'decimal:2',
        'controlado' => 'boolean',
        'requer_receita' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(EstoqueCategoria::class, 'categoria_id');
    }

    public function movimentacoes()
    {
        return $this->hasMany(EstoqueMovimentacao::class, 'produto_id');
    }
}

