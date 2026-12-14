<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Remove campos de autenticação que não são usados pelas oficinas. */
    public function up()
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropColumn(['password', 'email_verified_at', 'remember_token']);
        });
    }

    /** Recria os campos removidos para permitir reverter a migration. */
    public function down()
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
        });
    }
};
