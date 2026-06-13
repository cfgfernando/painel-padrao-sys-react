<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleCalendarSync extends Model
{
    protected $fillable = [
        'professional_id',
        'access_token',
        'refresh_token',
        'expires_at',
        'calendar_id',
        'sync_token',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }
}
