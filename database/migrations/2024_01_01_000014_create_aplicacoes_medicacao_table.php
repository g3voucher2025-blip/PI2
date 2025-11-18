<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aplicacoes_medicacao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescricao_item_id')->constrained('prescricao_itens')->onDelete('cascade');
            $table->foreignId('enfermeiro_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('data_hora_aplicacao');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicacoes_medicacao');
    }
};

