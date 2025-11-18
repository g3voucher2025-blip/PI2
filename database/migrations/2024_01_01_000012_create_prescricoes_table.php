<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescricoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('medico_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('internacao_id')->nullable()->constrained('internacoes')->onDelete('set null');
            $table->date('data_prescricao');
            $table->enum('tipo', ['Medicação', 'Dieta', 'Exame', 'Procedimento']);
            $table->text('observacoes')->nullable();
            $table->enum('status', ['Pendente', 'Aprovada', 'Dispensada', 'Aplicada', 'Cancelada'])->default('Pendente');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescricoes');
    }
};

