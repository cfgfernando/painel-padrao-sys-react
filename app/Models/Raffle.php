<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Raffle extends Model
{
    protected $fillable = [
        'title',
        'description',
        'prize_name',
        'prize_description',
        'status',
        'drawn_at',
        'winner_ticket_id',
        'audit_hash',
        'tickets_vip',
        'tickets_regular',
        'qualification_days_limit',
        'winner_cooldown_months',
        'server_seed',
        'client_seed_hash',
        'final_audit_hash',
        'is_auto_draw',
        'draw_scheduled_at',
        'image_path',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'drawn_at' => 'datetime',
        'draw_scheduled_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_auto_draw' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->server_seed)) {
                $model->server_seed = bin2hex(random_bytes(32));
            }
        });
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(RaffleTicket::class);
    }

    public function winnerTicket(): BelongsTo
    {
        return $this->belongsTo(RaffleTicket::class, 'winner_ticket_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(DrawAuditLog::class);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFinished($query)
    {
        return $query->whereIn('status', ['closed', 'finished']);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Rascunho',
            'active' => 'Aberto',
            'closed' => 'Assinado (Fechado)',
            'finished' => 'Sorteado',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'slate',
            'active' => 'blue',
            'closed' => 'amber',
            'finished' => 'emerald',
            default => 'slate',
        };
    }

    public function distributeTickets(): int
    {
        // Limpar bilhetes antigos se for regenerar
        $this->tickets()->delete();

        $query = Client::active();

        // Referência para o "mês do sorteio" (data programada, início ou criação)
        $referenceDate = $this->draw_scheduled_at ?? $this->starts_at ?? $this->created_at;
        
        $query->where(function ($q) use ($referenceDate) {
            // Condição 1: Clientes VIP ganham incondicionalmente
            $q->where('category', 'vip_monthly');
            
            // Condição 2: Clientes Regulares apenas se consumiram no mês do sorteio
            if ($referenceDate) {
                $q->orWhere(function ($sub) use ($referenceDate) {
                    $sub->where('category', '!=', 'vip_monthly')
                        ->whereMonth('last_service_date', $referenceDate->month)
                        ->whereYear('last_service_date', $referenceDate->year);
                });
            }
        });

        $clients = $query->get();
        $ticketCount = 0;
        $nextNumber = 1;
        $indexPosition = 0;

        foreach ($clients as $client) {
            // Verificar cooldown de vitória
            if ($this->winner_cooldown_months) {
                $recentWin = RaffleTicket::where('client_id', $client->id)
                    ->where('is_winner', true)
                    ->whereHas('raffle', function($q) {
                        $q->where('drawn_at', '>=', now()->subMonths($this->winner_cooldown_months));
                    })->exists();

                if ($recentWin) {
                    continue; // Ignora cliente se ele ganhou recentemente
                }
            }

            $qty = $client->category === 'vip_monthly' ? $this->tickets_vip : $this->tickets_regular;

            for ($i = 0; $i < $qty; $i++) {
                $this->tickets()->create([
                    'client_id' => $client->id,
                    'ticket_number' => 'BR-' . date('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT),
                    'index_position' => $indexPosition,
                    'is_valid_for_draw' => true,
                ]);
                $nextNumber++;
                $indexPosition++;
                $ticketCount++;
            }
        }

        $this->logAudit('TICKETS_GENERATED', ['total_generated' => $ticketCount, 'clients_evaluated' => $clients->count()]);

        return $ticketCount;
    }

    public function regenerateTickets(): int
    {
        return $this->distributeTickets();
    }

    public function lockSeeds(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        // Recupera bilhetes ordenados por index_position
        $tickets = $this->tickets()->where('is_valid_for_draw', true)->orderBy('index_position')->get();
        
        if ($tickets->isEmpty()) {
            return false;
        }

        // Concatena ID do bilhete + ID do cliente
        $concatenatedString = '';
        foreach ($tickets as $ticket) {
            $concatenatedString .= $ticket->id . '-' . $ticket->client_id . '|';
        }

        $clientSeedHash = hash('sha256', $concatenatedString);

        $this->update([
            'status' => 'closed',
            'client_seed_hash' => $clientSeedHash,
        ]);

        $this->logAudit('SEED_LOCKED', [
            'client_seed_hash' => $clientSeedHash,
            'total_valid_tickets' => $tickets->count()
        ]);

        return true;
    }

    public function draw(): ?RaffleTicket
    {
        if ($this->status !== 'closed' || $this->tickets()->where('is_valid_for_draw', true)->count() === 0) {
            return null;
        }

        $validTicketsCount = $this->tickets()->where('is_valid_for_draw', true)->count();
        
        // Matemática Provably Fair
        $finalAuditHash = hash('sha256', $this->server_seed . $this->client_seed_hash);
        
        // Pega os primeiros 8 caracteres (32 bits) hex e converte pra decimal
        $hexSegment = substr($finalAuditHash, 0, 8);
        $decimalValue = hexdec($hexSegment);
        
        // Módulo pelo total de bilhetes para achar o índice vencedor
        $winningIndex = $decimalValue % $validTicketsCount;

        // Encontra o bilhete pelo index_position (como eles são sequenciais 0 a N-1)
        $winner = $this->tickets()
            ->where('is_valid_for_draw', true)
            ->where('index_position', $winningIndex)
            ->first();

        if (!$winner) {
            // Fallback caso falte algum índice (não deveria acontecer)
            $winner = $this->tickets()->where('is_valid_for_draw', true)->orderBy('index_position')->skip($winningIndex)->first();
        }

        $winner->update(['is_winner' => true]);

        $this->update([
            'status' => 'finished',
            'drawn_at' => now(),
            'winner_ticket_id' => $winner->id,
            'final_audit_hash' => $finalAuditHash,
            'audit_hash' => $finalAuditHash, // mantendo por compatibilidade com histórico
        ]);

        $this->logAudit('DRAWN', [
            'final_audit_hash' => $finalAuditHash,
            'hex_segment' => $hexSegment,
            'decimal_value' => $decimalValue,
            'winning_index' => $winningIndex,
            'winner_ticket_number' => $winner->ticket_number,
            'winner_client_id' => $winner->client_id,
        ]);

        QueueNotification::create([
            'client_id' => $winner->client_id,
            'raffle_id' => $this->id,
            'type' => 'raffle_win',
            'message' => "Parabéns! Você ganhou o sorteio \"{$this->title}\" com o bilhete #{$winner->ticket_number}! Prêmio: {$this->prize_name}",
        ]);

        return $winner;
    }

    private function logAudit(string $actionEvent, array $payload)
    {
        $snapshot = json_encode($payload);
        $integrityHash = hash('sha256', $this->id . $actionEvent . $snapshot . now()->timestamp);

        $this->auditLogs()->create([
            'action_event' => $actionEvent,
            'payload_snapshot' => $payload,
            'integrity_hash' => $integrityHash,
        ]);
    }
}
