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
        Schema::table('raffles', function (Blueprint $table) {
            $table->boolean('is_auto_draw')->default(false)->after('winner_cooldown_months');
            $table->dateTime('draw_scheduled_at')->nullable()->after('is_auto_draw');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('raffles', function (Blueprint $table) {
            $table->dropColumn(['is_auto_draw', 'draw_scheduled_at']);
        });
    }
};
