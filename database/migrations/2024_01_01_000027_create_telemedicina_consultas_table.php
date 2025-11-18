<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telemedicina_consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agendamento_id')->constrained('agendamentos')->onDelete('cascade');
            $table->string('sala_virtual')->nullable();
            $table->string('link_consulta')->nullable();
            $table->dateTime('data_inicio')->nullable();
            $table->dateTime('data_fim')->nullable();
            $table->boolean('gravacao')->default(false);
            $table->string('arquivo_gravacao')->nullable();
            $table->enum('status', ['Agendada', 'Em Andamento', 'Concluída', 'Cancelada'])->default('Agendada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telemedicina_consultas');
    }
};

