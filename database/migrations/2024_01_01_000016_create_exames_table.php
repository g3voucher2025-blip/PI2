<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('solicitado_por')->constrained('users')->onDelete('cascade');
            $table->foreignId('agendamento_id')->nullable()->constrained('agendamentos')->onDelete('set null');
            $table->string('tipo')->comment('Laboratório, Imagem, etc');
            $table->string('nome_exame');
            $table->text('observacoes_solicitacao')->nullable();
            $table->enum('status', ['Solicitado', 'Em Coleta', 'Em Análise', 'Finalizado', 'Cancelado'])->default('Solicitado');
            $table->dateTime('data_solicitacao');
            $table->dateTime('data_coleta')->nullable();
            $table->dateTime('data_resultado')->nullable();
            $table->text('resultado')->nullable();
            $table->string('arquivo_laudo')->nullable();
            $table->string('arquivo_dicom')->nullable();
            $table->foreignId('realizado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exames');
    }
};

