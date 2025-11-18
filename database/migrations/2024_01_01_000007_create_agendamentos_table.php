<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->onDelete('set null');
            $table->dateTime('data_hora');
            $table->enum('tipo', ['Consulta', 'Retorno', 'Exame', 'Urgência', 'Telemedicina']);
            $table->string('sala')->nullable();
            $table->enum('status', ['Agendado', 'Confirmado', 'Em Atendimento', 'Concluído', 'Cancelado', 'Faltou'])->default('Agendado');
            $table->text('observacoes')->nullable();
            $table->boolean('encaixe')->default(false);
            $table->foreignId('agendado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};

