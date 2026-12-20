<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipController extends Controller
{
    public function index(): View
    {
        $arsip = ArsipSurat::orderByDesc('tanggal_terbit')->get();
        $jenisList = JenisSurat::where('is_active', true)->orderBy('nama')->pluck('nama');
        $menungguCount = PengajuanSurat::where('status', PengajuanSurat::STATUS_MENUNGGU)->count();

        $totalArsip = $arsip->count();
        $bulanIni = $arsip->filter(fn (ArsipSurat $a) => $a->tanggal_terbit->isCurrentMonth())->count();
        $kedaluwarsa = $arsip->filter(fn (ArsipSurat $a) => $a->is_expired)->count();
        $mendekati = $arsip->filter(fn (ArsipSurat $a) => $a->is_near_expiry || $a->is_expired)->count();

        $arsipJson = $arsip->map(fn (ArsipSurat $a) => $this->formatArsip($a))->values();

        return view('arsip.index', compact(
            'arsipJson',
            'jenisList',
            'menungguCount',
            'totalArsip',
            'bulanIni',
            'kedaluwarsa',
            'mendekati'
        ));
    }

    public function data(Request $request): JsonResponse
    {
        $query = ArsipSurat::query()->orderByDesc('tanggal_terbit');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('kode_arsip', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('jenis_surat', 'like', "%{$search}%")
                    ->orWhere('nik_pemohon', 'like', "%{$search}%");
            });
        }

        if (($jenis = (string) $request->query('jenis', 'semua')) !== 'semua' && $jenis !== '') {
            $query->where('jenis_surat', $jenis);
        }

        if ($request->query('status') === 'expired') {
            $query->whereDate('tanggal_retensi', '<', now()->toDateString());
        }

        $items = $query->get()->map(fn (ArsipSurat $a) => $this->formatArsip($a))->values();

        return response()->json([
            'data' => $items,
            'total' => $items->count(),
            'total_all' => ArsipSurat::count(),
            'expired_count' => ArsipSurat::whereDate('tanggal_retensi', '<', now()->toDateString())->count(),
        ]);
    }

    public function download(ArsipSurat $arsip): StreamedResponse
    {
        $terbit = $arsip->tanggal_terbit->locale('id')->translatedFormat('d F Y');
        $retensi = $arsip->tanggal_retensi->locale('id')->translatedFormat('d F Y');

        $content = implode("\n", [
            'SURATIN — Sistem Urusan Administrasi Terintegrasi',
            '====================================================',
            'Jenis Surat       : '.$arsip->jenis_surat,
            'Nomor Surat       : '.$arsip->nomor_surat,
            'Kode Arsip        : '.$arsip->kode_arsip,
            'Pemohon           : '.$arsip->nama_pemohon,
            'NIK Pemohon       : '.$arsip->nik_pemohon,
            'Tanggal Terbit    : '.$terbit,
            'Retensi Hingga    : '.$retensi,
            'Diverifikasi Oleh : '.($arsip->diverifikasi_oleh ?? '-'),
            'Disetujui Oleh    : '.($arsip->disetujui_oleh ?? '-'),
            'Keterangan        : '.($arsip->ringkasan_dokumen ?? '-'),
            '====================================================',
            'Dokumen arsip resmi '.config('suratin.kelurahan').'.',
        ])."\n";

        return response()->streamDownload(function () use ($content): void {
            echo $content;
        }, "{$arsip->kode_arsip}.txt", ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function signature(ArsipSurat $arsip): Response
    {
        abort_unless(
            $arsip->signature_path && Storage::disk('local')->exists($arsip->signature_path),
            404
        );

        return response()->file(Storage::disk('local')->path($arsip->signature_path), [
            'Content-Type' => 'image/png',
        ]);
    }

    public function destroy(Request $request, ArsipSurat $arsip): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->hasRole('admin', 'kades', 'petugas'), 403);

        if (! $arsip->is_expired && ! $user->hasRole('admin')) {
            return response()->json([
                'message' => 'Hanya Admin yang dapat menghapus arsip yang belum melewati masa retensi 10 tahun.',
            ], 403);
        }

        $kode = $arsip->kode_arsip;
        $jenis = $arsip->jenis_surat;
        $arsip->delete();

        AktivitasLog::record(
            $user,
            "Menghapus arsip surat {$kode} ({$jenis})",
            $kode,
            'arsip'
        );

        return response()->json([
            'message' => "Arsip {$kode} berhasil dihapus permanen.",
        ]);
    }

    public function destroyExpired(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->hasRole('admin', 'kades', 'petugas'), 403);

        $expired = ArsipSurat::whereDate('tanggal_retensi', '<', now()->toDateString())->get();
        $count = $expired->count();

        if ($count === 0) {
            return response()->json([
                'deleted' => 0,
                'message' => 'Tidak ada arsip yang melewati masa retensi 10 tahun.',
            ]);
        }

        foreach ($expired as $item) {
            $item->delete();
        }

        AktivitasLog::record(
            $user,
            "Membersihkan {$count} arsip yang telah melewati masa retensi 10 tahun",
            null,
            'arsip'
        );

        return response()->json([
            'deleted' => $count,
            'message' => "{$count} arsip kedaluwarsa (> 10 tahun) berhasil dihapus.",
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatArsip(ArsipSurat $a): array
    {
        return [
            'id' => $a->id,
            'archiveCode' => $a->kode_arsip,
            'letterNumber' => $a->nomor_surat,
            'jenis' => $a->jenis_surat,
            'pemohon' => $a->nama_pemohon,
            'nikPemohon' => $a->nik_pemohon,
            'tanggalTerbitLabel' => $a->tanggal_terbit->locale('id')->translatedFormat('d F Y'),
            'retensiLabel' => $a->tanggal_retensi->locale('id')->translatedFormat('d M Y'),
            'tahunTersisa' => $a->tahun_tersisa,
            'isExpired' => $a->is_expired,
            'isNearExpiry' => $a->is_near_expiry,
            'diverifikasiOleh' => $a->diverifikasi_oleh ?? '-',
            'disetujuiOleh' => $a->disetujui_oleh ?? '-',
            'ringkasan' => $a->ringkasan_dokumen ?? '',
            'hasSignature' => (bool) ($a->signature_path && Storage::disk('local')->exists($a->signature_path)),
            'signatureUrl' => route('arsip.signature', $a),
            'downloadUrl' => route('arsip.download', $a),
            'deleteUrl' => route('arsip.destroy', $a),
            'cetakUrl' => $a->pengajuan_surat_id ? route('surat.cetak', $a->pengajuan_surat_id) : null,
        ];
    }
}
