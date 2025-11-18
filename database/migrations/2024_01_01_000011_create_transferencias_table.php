<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internacao_id')->constrained('internacoes')->onDelete('cascade');
            $table->foreignId('leito_origem_id')->constrained('leitos')->onDelete('cascade');
            $table->foreignId('leito_destino_id')->constrained('leitos')->onDelete('cascade');
            $table->dateTime('data_transferencia');
            $table->text('motivo');
            $table->foreignId('transferido_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferencias');
    }
};

