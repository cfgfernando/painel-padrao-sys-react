<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'description' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Accessor para retornar a descrição sempre como string segura.
     */
    public function getFormattedDescriptionAttribute(): string
    {
        if (is_array($this->description)) {
            return json_encode($this->description, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return (string) ($this->description ?? $this->action ?? 'Ação registrada');
    }

    /**
     * Get the user who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
