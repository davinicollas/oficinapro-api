<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veiculos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('oficina_id')->constrained('oficinas')->cascadeOnDelete();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->string('marca', 100);
            $table->string('modelo', 150);
            $table->string('placa', 10);
            $table->unsignedSmallInteger('ano');
            $table->string('cor', 60)->nullable();
            $table->unsignedInteger('km')->nullable();
            $table->timestamps();
            $table->unique(['oficina_id', 'placa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
