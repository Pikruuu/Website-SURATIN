<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'aktor',
    'peran_aktor',
    'aksi',
    'kode_surat',
    'tipe',
    'created_at',
])]
class AktivitasLog extends Model
{
    protected $table = 'aktivitas_log';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?User $user, string $aksi, ?string $kodeSurat = null, string $tipe = 'info'): self
    {
        return static::create([
            'user_id' => $user?->id,
            'aktor' => $user?->name ?? 'Sistem',
            'peran_aktor' => $user?->role_label ?? 'Sistem',
            'aksi' => $aksi,
            'kode_surat' => $kodeSurat,
            'tipe' => $tipe,
            'created_at' => now(),
        ]);
    }
}
