<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nik', 'email', 'phone', 'address', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_WARGA = 'warga';

    public const ROLE_PETUGAS = 'petugas';

    public const ROLE_KADES = 'kades';

    public const ROLE_ADMIN = 'admin';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class);
    }

    public function aktivitasLog(): HasMany
    {
        return $this->hasMany(AktivitasLog::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_WARGA => 'Warga',
            self::ROLE_PETUGAS => 'Petugas Kelurahan',
            self::ROLE_KADES => 'Kepala Desa',
            self::ROLE_ADMIN => 'Admin Sistem',
            default => ucfirst($this->role),
        };
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'SR';
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_PETUGAS => route('petugas.dashboard'),
            self::ROLE_KADES => route('kades.approval'),
            self::ROLE_ADMIN => route('admin.dashboard'),
            default => route('warga.dashboard'),
        };
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
