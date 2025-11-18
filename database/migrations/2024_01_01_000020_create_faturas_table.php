<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atendimento_id')->nullable()->constrained('atendimentos')->onDelete('set null');
            $table->foreignId('internacao_id')->nullable()->constrained('internacoes')->onDelete('set null');
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->onDelete('set null');
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->string('numero_guia')->unique();
            $table->enum('tipo_guia', ['Consulta', 'SP/SADT', 'Internação']);
            $table->date('data_autorizacao')->nullable();
            $table->string('senha_autorizacao')->nullable();
            $table->enum('status', ['Pendente', 'Autorizada', 'Enviada', 'Glosada', 'Paga'])->default('Pendente');
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->text('observacoes')->nullable();
            $table->string('arquivo_xml_tiss')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturas');
    }
};

