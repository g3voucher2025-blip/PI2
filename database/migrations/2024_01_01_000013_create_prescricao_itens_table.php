<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescricao_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescricao_id')->constrained('prescricoes')->onDelete('cascade');
            $table->foreignId('medicamento_id')->constrained('medicamentos')->onDelete('cascade');
            $table->string('posologia');
            $table->string('via_administracao')->nullable();
            $table->integer('quantidade');
            $table->integer('frequencia_dias')->default(1);
            $table->integer('duracao_dias')->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('status', ['Pendente', 'Dispensado', 'Aplicado', 'Cancelado'])->default('Pendente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescricao_itens');
    }
};

