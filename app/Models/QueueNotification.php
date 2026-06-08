<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueNotification extends Model
{
    protected $table = 'notifications_queue';

    protected $fillable = [
        'client_id',
        'raffle_id',
        'type',
        'message',
        'status',
        'sent_at',
        'error_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function raffle(): BelongsTo
    {
        return $this->belongsTo(Raffle::class);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeQueued($query)
    {
        return $query->where('status', 'queued');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'queued' => 'Enfileirado',
            'sending' => 'Enviando',
            'sent' => 'Enviado',
            'failed' => 'Falhou',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'queued' => 'amber',
            'sending' => 'blue',
            'sent' => 'emerald',
            'failed' => 'rose',
            default => 'slate',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'raffle_win' => 'Sorteio — Ganhador',
            'raffle_ticket' => 'Sorteio — Bilhete',
            'general' => 'Geral',
            default => $this->type,
        };
    }

    public function getWhatsappMessage(): string
    {
        $clientName = explode(' ', $this->client?->name ?? '')[0];
        $raffleTitle = $this->raffle?->title ?? 'do sorteio';
        $prizeName   = $this->raffle?->prize_name ?? 'prêmio';

        return match ($this->type) {
            'raffle_win' => "Parabéns, {$clientName}! Você foi SORTEADO(a) no *{$raffleTitle}* e ganhou *{$prizeName}*! Entre em contato para resgatar seu prêmio.",
            'raffle_ticket' => "Olá, {$clientName}! Você recebeu um bilhete para concorrer no *{$raffleTitle}*. O prêmio é *{$prizeName}*! Boa sorte!",
            default => $this->message,
        };
    }

    public function getWhatsappUrl(): string
    {
        $phone = $this->client?->phone;
        if (!$phone) return '#';
        $phoneClean = preg_replace('/\D/', '', $phone);
        return 'https://wa.me/55' . $phoneClean . '?text=' . urlencode($this->getWhatsappMessage());
    }
}
