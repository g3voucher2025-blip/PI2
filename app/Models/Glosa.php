<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Glosa extends Model
{
    use HasFactory;

    protected $fillable = [
        'fatura_id',
        'motivo',
        'valor_glosado',
        'status',
        'registrado_por',
    ];

    protected $casts = [
        'valor_glosado' => 'decimal:2',
    ];

    public function fatura()
    {
        return $this->belongsTo(Fatura::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}

