<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Altera a coluna status original para redefini-la (para suportar closed)
        // Isso depende de doctrine/dbal em algumas versões antigas, mas o Laravel 11/12
        // já usa DBAL internamente ou suporte nativo para modify. Em SQLite pode haver problemas,
        // mas assumimos MySQL. Uma forma segura é simplesmente alterar via comando SQL direto
        // ou mudar de Enum para String e controlar no código.
        // Vamos alterar a definição.
        
        Schema::table('raffles', function (Blueprint $table) {
            $table->integer('tickets_vip')->default(3)->after('prize_description');
            $table->integer('tickets_regular')->default(1)->after('tickets_vip');
            $table->integer('qualification_days_limit')->nullable()->after('tickets_regular');
            $table->integer('winner_cooldown_months')->nullable()->after('qualification_days_limit');
            
            $table->string('server_seed', 64)->nullable()->after('winner_ticket_id');
            $table->string('client_seed_hash', 64)->nullable()->after('server_seed');
            $table->string('final_audit_hash', 64)->nullable()->after('client_seed_hash');
        });
        
        // Altera a coluna status para um campo string para evitar problemas de alteração de enum
        // Vamos usar DB puro para garantir
        \DB::statement("ALTER TABLE raffles MODIFY COLUMN status ENUM('draft', 'active', 'closed', 'finished') DEFAULT 'draft'");

        Schema::table('raffle_tickets', function (Blueprint $table) {
            $table->unsignedInteger('index_position')->nullable()->after('ticket_number');
            $table->boolean('is_valid_for_draw')->default(true)->after('index_position');
        });
    }

    public function down(): void
    {
        Schema::table('raffle_tickets', function (Blueprint $table) {
            $table->dropColumn(['index_position', 'is_valid_for_draw']);
        });

        Schema::table('raffles', function (Blueprint $table) {
            $table->dropColumn([
                'tickets_vip',
                'tickets_regular',
                'qualification_days_limit',
                'winner_cooldown_months',
                'server_seed',
                'client_seed_hash',
                'final_audit_hash'
            ]);
        });
    }
};
