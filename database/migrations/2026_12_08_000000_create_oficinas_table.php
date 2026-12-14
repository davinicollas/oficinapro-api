<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Cria a tabela de oficinas com os campos usados pelo cadastro. */
    public function up()
    {
        Schema::create('oficinas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('proprietario')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /** Remove a tabela de oficinas ao reverter esta migration. */
    public function down()
    {
        Schema::dropIfExists('oficinas');
    }
};
