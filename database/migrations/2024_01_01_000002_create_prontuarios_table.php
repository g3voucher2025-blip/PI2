<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prontuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->text('historico_clinico')->nullable();
            $table->text('alergias')->nullable();
            $table->text('medicamentos_uso_continuo')->nullable();
            $table->text('cirurgias_anteriores')->nullable();
            $table->text('doencas_cronicas')->nullable();
            $table->string('tipo_sanguineo', 5)->nullable();
            $table->text('observacoes_gerais')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuarios');
    }
};

