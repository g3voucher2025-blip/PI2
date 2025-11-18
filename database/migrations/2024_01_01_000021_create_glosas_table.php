<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('glosas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fatura_id')->constrained('faturas')->onDelete('cascade');
            $table->text('motivo');
            $table->decimal('valor_glosado', 10, 2);
            $table->enum('status', ['Pendente', 'Aceita', 'Recusada', 'Recursada'])->default('Pendente');
            $table->foreignId('registrado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('glosas');
    }
};

