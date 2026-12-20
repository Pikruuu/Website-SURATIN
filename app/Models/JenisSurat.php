<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode',
    'nama',
    'judul_dokumen',
    'deskripsi',
    'persyaratan',
    'ikon',
    'warna',
    'prefix_nomor',
    'is_active',
])]
class JenisSurat extends Model
{
    protected $table = 'jenis_surat';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class);
    }
}
