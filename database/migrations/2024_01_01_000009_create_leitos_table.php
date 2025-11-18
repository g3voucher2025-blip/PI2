<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leitos', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->string('ala')->nullable();
            $table->enum('tipo', ['UTI', 'Enfermaria', 'Isolamento', 'Quarto', 'Observação']);
            $table->enum('status', ['Disponível', 'Ocupado', 'Higienização', 'Manutenção'])->default('Disponível');
            $table->text('equipamentos')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leitos');
    }
};

