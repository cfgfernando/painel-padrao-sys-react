<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // CPF criptografado via AES (Laravel encrypted cast)
            $table->text('cpf')->nullable()->after('phone');
            // SHA-256 do CPF puro (11 dígitos) — usado para índice UNIQUE
            $table->string('cpf_hash', 64)->nullable()->unique()->after('cpf');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['cpf_hash']);
            $table->dropColumn(['cpf', 'cpf_hash']);
        });
    }
};
