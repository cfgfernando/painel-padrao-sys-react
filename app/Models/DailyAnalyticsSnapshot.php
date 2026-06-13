<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyAnalyticsSnapshot extends Model
{
    protected $fillable = [
        'date',
        'total_revenue',
        'appointments_count',
        'new_clients_count',
        'revenue_by_professional',
        'appointments_heatmap',
    ];

    protected $casts = [
        'date' => 'date',
        'total_revenue' => 'decimal:2',
        'revenue_by_professional' => 'array',
        'appointments_heatmap' => 'array',
    ];
}
