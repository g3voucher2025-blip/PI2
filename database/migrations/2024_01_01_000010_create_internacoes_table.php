<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('leito_id')->constrained('leitos')->onDelete('cascade');
            $table->foreignId('medico_responsavel_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('data_internacao');
            $table->dateTime('data_alta')->nullable();
            $table->text('diagnostico');
            $table->string('cid')->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('status', ['Internado', 'Alta', 'Transferido', 'Óbito'])->default('Internado');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internacoes');
    }
};

