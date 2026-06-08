<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RaffleTicket extends Model
{
    protected $fillable = [
        'raffle_id',
        'client_id',
        'ticket_number',
        'index_position',
        'is_valid_for_draw',
        'is_winner',
        'prize_claimed_at',
    ];

    protected $casts = [
        'is_valid_for_draw' => 'boolean',
        'is_winner' => 'boolean',
        'prize_claimed_at' => 'datetime',
    ];

    public function raffle(): BelongsTo
    {
        return $this->belongsTo(Raffle::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
