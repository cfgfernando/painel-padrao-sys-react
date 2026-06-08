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
        Schema::table('clients', function (Blueprint $table) {
            $table->date('last_service_date')->nullable()->after('is_active');
            $table->date('birthdate')->nullable()->after('last_service_date');
            $table->foreignId('favorite_barber_id')->nullable()->constrained('users')->nullOnDelete()->after('birthdate');
            $table->boolean('lgpd_opt_in')->default(false)->after('favorite_barber_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['favorite_barber_id']);
            $table->dropColumn(['last_service_date', 'birthdate', 'favorite_barber_id', 'lgpd_opt_in']);
        });
    }
};
