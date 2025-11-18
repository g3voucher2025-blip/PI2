<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estoque_produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('estoque_categorias')->onDelete('cascade');
            $table->string('nome');
            $table->string('codigo_barras')->nullable();
            $table->string('unidade_medida')->default('UN');
            $table->integer('estoque_minimo')->default(0);
            $table->integer('estoque_atual')->default(0);
            $table->decimal('valor_unitario', 10, 2)->nullable();
            $table->boolean('controlado')->default(false);
            $table->boolean('requer_receita')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_produtos');
    }
};

