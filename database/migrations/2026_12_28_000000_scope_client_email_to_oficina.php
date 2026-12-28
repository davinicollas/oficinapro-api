<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table): void {
            if (!Schema::hasColumn('clientes', 'oficina_id')) {
                $table->unsignedBigInteger('oficina_id')->nullable()->index();
            }
            $table->dropUnique('clientes_email_unique');
            $table->unique(['oficina_id', 'email'], 'clientes_oficina_email_unique');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table): void {
            $table->dropUnique('clientes_oficina_email_unique');
            $table->unique('email', 'clientes_email_unique');
        });
    }
};
