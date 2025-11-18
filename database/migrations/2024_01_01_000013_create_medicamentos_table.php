<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('principio_ativo')->nullable();
            $table->string('apresentacao')->nullable();
            $table->string('fabricante')->nullable();
            $table->string('codigo_barras')->nullable();
            $table->boolean('controlado')->default(false);
            $table->text('contraindicacoes')->nullable();
            $table->text('interacoes')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};

