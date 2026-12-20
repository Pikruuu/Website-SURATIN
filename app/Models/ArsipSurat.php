<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pengajuan_surat_id',
    'kode_arsip',
    'nomor_surat',
    'jenis_surat',
    'nama_pemohon',
    'nik_pemohon',
    'diverifikasi_oleh',
    'disetujui_oleh',
    'signature_path',
    'tanggal_terbit',
    'tanggal_retensi',
    'ringkasan_dokumen',
])]
class ArsipSurat extends Model
{
    protected $table = 'arsip_surat';

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_retensi' => 'date',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanSurat::class, 'pengajuan_surat_id');
    }

    public function getTahunTersisaAttribute(): int
    {
        if ($this->tanggal_retensi->isPast()) {
            return 0;
        }

        return max(0, (int) now()->diffInYears($this->tanggal_retensi, false));
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->tanggal_retensi->isPast();
    }

    public function getIsNearExpiryAttribute(): bool
    {
        return ! $this->is_expired && $this->tanggal_retensi->lte(now()->addYear());
    }
}
