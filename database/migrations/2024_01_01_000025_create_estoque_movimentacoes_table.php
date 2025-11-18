<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estoque_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained('estoque_produtos')->onDelete('cascade');
            $table->enum('tipo', ['Entrada', 'Saída', 'Ajuste']);
            $table->integer('quantidade');
            $table->string('lote')->nullable();
            $table->date('validade')->nullable();
            $table->text('motivo');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('prescricao_id')->nullable()->constrained('prescricoes')->onDelete('set null');
            $table->foreignId('atendimento_id')->nullable()->constrained('atendimentos')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_movimentacoes');
    }
};

