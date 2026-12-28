<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Cria a tabela de clientes com os campos usados pelo cadastro. */
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('oficina_id')->index();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('telefone');
            $table->string('cpf')->nullable();
            $table->timestamps();
        });
    }

    /** Remove a tabela de clientes ao reverter esta migration. */
    public function down()
    {
            Schema::dropIfExists('clientes');
    }
};
