<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raffle_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raffle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_number');
            $table->boolean('is_winner')->default(false);
            $table->timestamps();

            $table->unique(['raffle_id', 'ticket_number']);
            $table->index(['raffle_id', 'client_id']);
        });

        // Add FK constraint on raffles.winner_ticket_id after raffle_tickets exists
        Schema::table('raffles', function (Blueprint $table) {
            $table->foreign('winner_ticket_id')
                  ->references('id')
                  ->on('raffle_tickets')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('raffles', function (Blueprint $table) {
            $table->dropForeign(['winner_ticket_id']);
        });

        Schema::dropIfExists('raffle_tickets');
    }
};
