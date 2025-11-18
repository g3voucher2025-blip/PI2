<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procedimentos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_tuss')->nullable();
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->enum('tipo', ['Consulta', 'Exame', 'Cirurgia', 'Procedimento', 'Internação']);
            $table->decimal('valor', 10, 2)->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procedimentos');
    }
};

