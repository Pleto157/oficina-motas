<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('servicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_servico_id')->constrained('tipo_servicos')->onDelete('cascade');
            $table->string('titulo');
            $table->string('modelo_mota');
            $table->text('descricao');
            $table->text('pecas_incluidas')->nullable();
            $table->decimal('preco', 8, 2);
            $table->integer('tempo_estimado_horas');
            $table->string('imagem_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
