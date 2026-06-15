<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'active'            => 'boolean',
    ];

    // =========================================================================
    // RELACIONAMENTOS
    // =========================================================================

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // =========================================================================
    // HELPERS RBAC
    // =========================================================================

    public function isAdmin(): bool
    {
        return $this->role === 'Admin' || $this->role === 'Administrador';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'Admin' => 'Administrador',
            'User'  => 'Usuário Padrão',
            default => (string) ($this->role ?? 'Sem Perfil'),
        };
    }
}
