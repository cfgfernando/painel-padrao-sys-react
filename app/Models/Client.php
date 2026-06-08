<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'cpf',
        'cpf_hash',
        'category',
        'is_active',
        'last_service_date',
        'birthdate',
        'favorite_barber_id',
        'lgpd_opt_in',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'lgpd_opt_in'      => 'boolean',
        'last_service_date'=> 'date',
        'birthdate'        => 'date',
        'cpf'              => 'encrypted', // AES-256-CBC via APP_KEY
    ];

    // -------------------------------------------------------
    // Helpers CPF
    // -------------------------------------------------------

    /** Gera o hash SHA-256 do CPF limpo (apenas dígitos) para busca única */
    public static function hashCpf(string $cpf): string
    {
        return hash('sha256', preg_replace('/\D/', '', $cpf));
    }

    /** Retorna o CPF mascarado para exibição no portal público (ex: ***.456.789-**) */
    public function getPrivacyCpfAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->cpf);
        if (strlen($digits) !== 11) {
            return '***.***.***-**';
        }
        // Exibe apenas os dígitos 6-8 (posições do meio-final)
        return '***.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-**';
    }

    /** Busca cliente pelo hash do CPF */
    public function scopeByCpf($query, string $cpf)
    {
        return $query->where('cpf_hash', self::hashCpf($cpf));
    }

    // -------------------------------------------------------
    // Relacionamentos
    // -------------------------------------------------------

    public function favoriteBarber()
    {
        return $this->belongsTo(Professional::class, 'favorite_barber_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(RaffleTicket::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(QueueNotification::class);
    }

    public function communications(): HasMany
    {
        return $this->hasMany(ClientCommunication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeVip($query)
    {
        return $query->where('category', 'vip_monthly');
    }

    public function scopeRegular($query)
    {
        return $query->where('category', 'regular');
    }

    public function getFormattedPhoneAttribute(): string
    {
        $phone = preg_replace('/\D/', '', $this->phone);
        if (strlen($phone) === 11) {
            return sprintf('(%s) %s-%s', substr($phone, 0, 2), substr($phone, 2, 5), substr($phone, 7));
        }
        return $this->phone;
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'vip_monthly' => 'Mensalista VIP',
            default => 'Regular',
        };
    }

    public function getPrivacyNameAttribute(): string
    {
        $parts = explode(' ', $this->name);
        if (count($parts) <= 1) {
            return substr($this->name, 0, 3) . str_repeat('*', max(0, strlen($this->name) - 3));
        }
        $first = $parts[0];
        $masked = array_map(function ($part) {
            return substr($part, 0, 1) . str_repeat('*', max(0, strlen($part) - 1));
        }, array_slice($parts, 1));

        return $first . ' ' . implode(' ', $masked);
    }
}
