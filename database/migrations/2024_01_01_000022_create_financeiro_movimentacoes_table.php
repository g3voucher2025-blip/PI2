<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financeiro_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['Receita', 'Despesa']);
            $table->enum('categoria', ['Faturamento', 'Salário', 'Fornecedor', 'Equipamento', 'Outro']);
            $table->string('descricao');
            $table->decimal('valor', 10, 2);
            $table->date('data_vencimento');
            $table->date('data_pagamento')->nullable();
            $table->enum('status', ['Pendente', 'Pago', 'Vencido', 'Cancelado'])->default('Pendente');
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->onDelete('set null');
            $table->foreignId('fatura_id')->nullable()->constrained('faturas')->onDelete('set null');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financeiro_movimentacoes');
    }
};

