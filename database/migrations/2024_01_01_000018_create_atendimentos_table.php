<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atendimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('profissional_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('agendamento_id')->nullable()->constrained('agendamentos')->onDelete('set null');
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->onDelete('set null');
            $table->dateTime('data_atendimento');
            $table->text('queixa_principal')->nullable();
            $table->text('anamnese')->nullable();
            $table->text('exame_fisico')->nullable();
            $table->string('cid')->nullable();
            $table->text('conduta')->nullable();
            $table->enum('tipo', ['Consulta', 'Retorno', 'Urgência', 'Pronto Atendimento']);
            $table->enum('status', ['Em Andamento', 'Concluído', 'Cancelado'])->default('Em Andamento');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atendimentos');
    }
};

