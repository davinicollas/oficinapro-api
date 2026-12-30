<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordens_servico', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('oficina_id')->constrained('oficinas')->cascadeOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('veiculo_id')->constrained('veiculos')->restrictOnDelete();
            $table->string('status', 20)->default('aberta');
            $table->date('data_entrada');
            $table->date('data_previsao')->nullable();
            $table->text('descricao');
            $table->decimal('desconto', 10, 2)->default(0);
            $table->string('forma_pagamento', 40)->nullable();
            $table->text('observacao')->nullable();
            $table->timestamps();
            $table->index(['oficina_id', 'status']);
        });

        Schema::create('itens_ordem_servico', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ordem_servico_id')->constrained('ordens_servico')->cascadeOnDelete();
            $table->string('descricao');
            $table->string('tipo', 10);
            $table->unsignedSmallInteger('quantidade');
            $table->decimal('valor_unitario', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_ordem_servico');
        Schema::dropIfExists('ordens_servico');
    }
};
