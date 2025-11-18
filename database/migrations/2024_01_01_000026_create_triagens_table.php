<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('triagens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('enfermeiro_id')->constrained('users')->onDelete('cascade');
            $table->enum('classificacao_risco', ['Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul'])->comment('Protocolo Manchester');
            $table->text('queixa_principal');
            $table->json('sinais_vitais');
            $table->text('observacoes')->nullable();
            $table->dateTime('data_triagem');
            $table->foreignId('atendimento_id')->nullable()->constrained('atendimentos')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('triagens');
    }
};

