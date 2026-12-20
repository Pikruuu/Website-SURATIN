<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'kode',
    'user_id',
    'jenis_surat_id',
    'nama_pemohon',
    'nik_pemohon',
    'alamat_pemohon',
    'telepon_pemohon',
    'email_pemohon',
    'keperluan',
    'status',
    'nomor_surat',
    'catatan_petugas',
    'catatan_kades',
    'catatan_penolakan',
    'checklist_json',
    'signature_path',
    'diverifikasi_oleh',
    'diverifikasi_pada',
    'disetujui_oleh',
    'disetujui_pada',
    'diterbitkan_oleh',
    'diterbitkan_pada',
    'ditolak_oleh',
    'ditolak_pada',
    'tanggal_pengajuan',
])]
class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DITERUSKAN = 'diteruskan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    protected function casts(): array
    {
        return [
            'checklist_json' => 'array',
            'diverifikasi_pada' => 'datetime',
            'disetujui_pada' => 'datetime',
            'diterbitkan_pada' => 'datetime',
            'ditolak_pada' => 'datetime',
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(BerkasLampiran::class);
    }

    public function arsip(): HasOne
    {
        return $this->hasOne(ArsipSurat::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh');
    }

    public function penolak(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditolak_oleh');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
            self::STATUS_DITERUSKAN => 'Diteruskan ke Kades',
            self::STATUS_DISETUJUI => 'Disetujui Kades',
            self::STATUS_SELESAI => 'Surat Selesai',
            self::STATUS_DITOLAK => 'Ditolak / Revisi',
            default => ucfirst($this->status),
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bi-clock',
            self::STATUS_DITERUSKAN => 'bi-send',
            self::STATUS_DISETUJUI => 'bi-check2',
            self::STATUS_SELESAI => 'bi-check-circle',
            self::STATUS_DITOLAK => 'bi-x-circle',
            default => 'bi-file-earmark',
        };
    }

    public function getProgressPercentAttribute(): int
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 20,
            self::STATUS_DITERUSKAN => 55,
            self::STATUS_DISETUJUI => 80,
            self::STATUS_SELESAI => 100,
            self::STATUS_DITOLAK => 100,
            default => 0,
        };
    }

    public function getProgressLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Pending',
            self::STATUS_DITERUSKAN => 'Verifikasi OK',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITOLAK => 'Ditolak',
            default => '-',
        };
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama_pemohon)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'PM';
    }

    public static function generateKode(): string
    {
        $year = now()->format('Y');
        $prefix = "SRT-{$year}-";
        $latest = static::where('kode', 'like', "{$prefix}%")
            ->orderByDesc('kode')
            ->value('kode');

        $seq = 1;
        if ($latest) {
            $seq = ((int) substr($latest, strlen($prefix))) + 1;
        }

        return sprintf('%s%04d', $prefix, $seq);
    }

    public static function generateNomorSurat(string $prefix = '470', ?Carbon $date = null): string
    {
        $date ??= now();
        $roman = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $monthRoman = $roman[(int) $date->format('n')];
        $year = $date->format('Y');
        $kodeKel = config('suratin.kode_kelurahan', 'KEL-SKM');

        $countYear = ArsipSurat::whereYear('tanggal_terbit', $year)->count() + 1;
        $candidate = sprintf('%s/%03d/%s/%s/%s', $prefix, $countYear, $kodeKel, $monthRoman, $year);

        while (ArsipSurat::where('nomor_surat', $candidate)->exists() || static::where('nomor_surat', $candidate)->exists()) {
            $countYear++;
            $candidate = sprintf('%s/%03d/%s/%s/%s', $prefix, $countYear, $kodeKel, $monthRoman, $year);
        }

        return $candidate;
    }

    public function buildTimeline(): array
    {
        $steps = [
            [
                'key' => 'submitted',
                'title' => 'Pengajuan Diterima',
                'description' => 'Formulir dan berkas lampiran diterima oleh sistem.',
                'time' => $this->tanggal_pengajuan?->locale('id')->translatedFormat('d F Y, H.i').' WIB',
                'state' => 'done',
                'icon' => 'bi-send',
            ],
            [
                'key' => 'verified',
                'title' => 'Verifikasi Petugas',
                'description' => $this->diverifikasi_pada
                    ? 'Berkas diverifikasi oleh '.($this->verifikator?->name ?? 'Petugas Kelurahan').'.'.($this->catatan_petugas ? ' Catatan: '.$this->catatan_petugas : '')
                    : ($this->status === self::STATUS_DITOLAK && ! $this->diverifikasi_pada
                        ? 'Ditolak oleh petugas: '.($this->catatan_penolakan ?? '-')
                        : 'Menunggu pemeriksaan kelengkapan berkas oleh petugas.'),
                'time' => $this->diverifikasi_pada
                    ? $this->diverifikasi_pada->locale('id')->translatedFormat('d F Y, H.i').' WIB'
                    : ($this->status === self::STATUS_DITOLAK && ! $this->diverifikasi_pada ? $this->ditolak_pada?->locale('id')->translatedFormat('d F Y, H.i').' WIB' : null),
                'state' => $this->diverifikasi_pada
                    ? 'done'
                    : ($this->status === self::STATUS_DITOLAK ? 'rejected' : 'current'),
                'icon' => $this->status === self::STATUS_DITOLAK && ! $this->diverifikasi_pada ? 'bi-x-circle' : 'bi-clipboard-check',
            ],
            [
                'key' => 'approved',
                'title' => 'Persetujuan Kepala Desa',
                'description' => $this->disetujui_pada
                    ? 'Disetujui & ditandatangani digital oleh '.($this->penyetuju?->name ?? 'Kepala Desa').'.'.($this->catatan_kades ? ' Catatan: '.$this->catatan_kades : '')
                    : ($this->status === self::STATUS_DITOLAK && $this->diverifikasi_pada
                        ? 'Ditolak oleh Kepala Desa: '.($this->catatan_penolakan ?? '-')
                        : 'Menunggu pengesahan dan tanda tangan digital Kepala Desa.'),
                'time' => $this->disetujui_pada
                    ? $this->disetujui_pada->locale('id')->translatedFormat('d F Y, H.i').' WIB'
                    : ($this->status === self::STATUS_DITOLAK && $this->diverifikasi_pada ? $this->ditolak_pada?->locale('id')->translatedFormat('d F Y, H.i').' WIB' : null),
                'state' => $this->disetujui_pada
                    ? 'done'
                    : ($this->status === self::STATUS_DITOLAK && $this->diverifikasi_pada
                        ? 'rejected'
                        : ($this->status === self::STATUS_DITERUSKAN ? 'current' : 'pending')),
                'icon' => $this->status === self::STATUS_DITOLAK && $this->diverifikasi_pada ? 'bi-x-circle' : 'bi-shield-check',
            ],
            [
                'key' => 'published',
                'title' => 'Surat Terbit & Diarsipkan',
                'description' => $this->diterbitkan_pada
                    ? 'Surat resmi diterbitkan dengan nomor '.$this->nomor_surat.' dan diarsipkan selama 10 tahun.'
                    : 'Menunggu penerbitan nomor surat dan pengiriman dokumen final ke pemohon.',
                'time' => $this->diterbitkan_pada?->locale('id')->translatedFormat('d F Y, H.i').' WIB',
                'state' => $this->diterbitkan_pada
                    ? 'done'
                    : ($this->status === self::STATUS_DISETUJUI ? 'current' : 'pending'),
                'icon' => 'bi-file-earmark-check',
            ],
        ];

        return $steps;
    }
}
