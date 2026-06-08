<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrawAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'raffle_id',
        'action_event',
        'payload_snapshot',
        'integrity_hash',
    ];

    protected $casts = [
        'payload_snapshot' => 'array',
    ];

    public function raffle(): BelongsTo
    {
        return $this->belongsTo(Raffle::class);
    }
}
