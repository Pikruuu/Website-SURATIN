<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pengajuan_surat_id',
    'nama_asli',
    'path',
    'mime_type',
    'ukuran_bytes',
])]
class BerkasLampiran extends Model
{
    protected $table = 'berkas_lampiran';

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanSurat::class, 'pengajuan_surat_id');
    }

    public function getUkuranLabelAttribute(): string
    {
        $bytes = $this->ukuran_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }
        if ($bytes >= 1024) {
            return (int) round($bytes / 1024).' KB';
        }

        return $bytes.' B';
    }

    public function getIconAttribute(): string
    {
        if (str_contains($this->mime_type, 'pdf')) {
            return 'bi-file-earmark-pdf';
        }
        if (str_starts_with($this->mime_type, 'image/')) {
            return 'bi-file-earmark-image';
        }

        return 'bi-file-earmark-text';
    }
}
