<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function dashboard(): View
    {
        $all = PengajuanSurat::with(['jenisSurat', 'user'])
            ->latest('tanggal_pengajuan')
            ->get();

        $counts = [
            'semua' => $all->count(),
            'menunggu' => $all->where('status', PengajuanSurat::STATUS_MENUNGGU)->count(),
            'diteruskan' => $all->where('status', PengajuanSurat::STATUS_DITERUSKAN)->count(),
            'disetujui' => $all->where('status', PengajuanSurat::STATUS_DISETUJUI)->count(),
            'selesai' => $all->where('status', PengajuanSurat::STATUS_SELESAI)->count(),
            'ditolak' => $all->where('status', PengajuanSurat::STATUS_DITOLAK)->count(),
        ];

        $perluTindakan = $all->where('status', PengajuanSurat::STATUS_MENUNGGU)->take(3);
        $siapTerbit = $all->where('status', PengajuanSurat::STATUS_DISETUJUI)->take(2);
        $activities = AktivitasLog::latest('created_at')->limit(6)->get();
        $jenisSuratList = JenisSurat::where('is_active', true)->orderBy('nama')->get();

        return view('petugas.dashboard', compact(
            'all',
            'counts',
            'perluTindakan',
            'siapTerbit',
            'activities',
            'jenisSuratList'
        ));
    }

    public function antrean(): View
    {
        $all = PengajuanSurat::with(['jenisSurat', 'user'])
            ->latest('tanggal_pengajuan')
            ->get();

        $counts = [
            'semua' => $all->count(),
            'menunggu' => $all->where('status', PengajuanSurat::STATUS_MENUNGGU)->count(),
            'diteruskan' => $all->where('status', PengajuanSurat::STATUS_DITERUSKAN)->count(),
            'disetujui' => $all->where('status', PengajuanSurat::STATUS_DISETUJUI)->count(),
            'selesai' => $all->where('status', PengajuanSurat::STATUS_SELESAI)->count(),
            'ditolak' => $all->where('status', PengajuanSurat::STATUS_DITOLAK)->count(),
        ];

        $jenisSuratList = JenisSurat::where('is_active', true)->orderBy('nama')->get();

        return view('petugas.antrean', compact('all', 'counts', 'jenisSuratList'));
    }

    public function detail(PengajuanSurat $pengajuan): View
    {
        $pengajuan->load(['jenisSurat', 'lampiran', 'verifikator', 'penyetuju', 'penerbit', 'arsip']);
        $menungguCount = PengajuanSurat::where('status', PengajuanSurat::STATUS_MENUNGGU)->count();

        if ($pengajuan->status === PengajuanSurat::STATUS_DISETUJUI) {
            return view('petugas.detail-disetujui', compact('pengajuan', 'menungguCount'));
        }

        return view('petugas.detail', compact('pengajuan', 'menungguCount'));
    }

    public function teruskan(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== PengajuanSurat::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengajuan ini sudah diproses dan tidak dalam status Menunggu Verifikasi.');
        }

        $validated = $request->validate([
            'checklist' => ['required', 'array', 'min:4'],
            'checklist.*' => ['string'],
            'catatan_petugas' => ['nullable', 'string', 'max:1000'],
        ], [
            'checklist.required' => 'Seluruh checklist verifikasi wajib dicentang.',
            'checklist.min' => 'Centang seluruh 4 poin checklist verifikasi sebelum meneruskan ke Kepala Desa.',
        ]);

        $user = $request->user();

        $pengajuan->update([
            'status' => PengajuanSurat::STATUS_DITERUSKAN,
            'checklist_json' => array_values($validated['checklist']),
            'catatan_petugas' => $validated['catatan_petugas'] ?: 'Berkas telah diperiksa dan dinyatakan lengkap.',
            'diverifikasi_oleh' => $user->id,
            'diverifikasi_pada' => now(),
        ]);

        AktivitasLog::record(
            $user,
            "Memverifikasi berkas {$pengajuan->kode} milik {$pengajuan->nama_pemohon} dan meneruskan ke Kepala Desa",
            $pengajuan->kode,
            'verifikasi'
        );

        return redirect()
            ->route('petugas.antrean')
            ->with('success', "Berkas {$pengajuan->kode} berhasil diverifikasi dan diteruskan ke Kepala Desa.");
    }

    public function tolak(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== PengajuanSurat::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengajuan ini sudah tidak dapat ditolak dari antrean verifikasi.');
        }

        $validated = $request->validate([
            'catatan_petugas' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_petugas.required' => 'Alasan penolakan wajib diisi pada kolom Catatan Petugas.',
            'catatan_petugas.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $user = $request->user();

        $pengajuan->update([
            'status' => PengajuanSurat::STATUS_DITOLAK,
            'catatan_petugas' => $validated['catatan_petugas'],
            'catatan_penolakan' => $validated['catatan_petugas'],
            'ditolak_oleh' => $user->id,
            'ditolak_pada' => now(),
        ]);

        AktivitasLog::record(
            $user,
            "Menolak berkas {$pengajuan->kode} milik {$pengajuan->nama_pemohon}",
            $pengajuan->kode,
            'tolak'
        );

        return redirect()
            ->route('petugas.antrean')
            ->with('success', "Berkas {$pengajuan->kode} telah ditolak dan dikembalikan kepada pemohon.");
    }

    public function terbitkan(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== PengajuanSurat::STATUS_DISETUJUI) {
            return back()->with('error', 'Hanya surat yang sudah disetujui Kepala Desa yang dapat diterbitkan.');
        }

        $user = $request->user();
        $pengajuan->loadMissing(['jenisSurat', 'verifikator', 'penyetuju']);

        DB::transaction(function () use ($pengajuan, $user): void {
            $terbit = now();
            $nomorSurat = $pengajuan->nomor_surat ?: PengajuanSurat::generateNomorSurat(
                $pengajuan->jenisSurat->prefix_nomor ?? '470',
                $terbit
            );

            $pengajuan->update([
                'status' => PengajuanSurat::STATUS_SELESAI,
                'nomor_surat' => $nomorSurat,
                'diterbitkan_oleh' => $user->id,
                'diterbitkan_pada' => $terbit,
            ]);

            $retensiTahun = (int) config('suratin.retensi_tahun', 10);

            ArsipSurat::updateOrCreate(
                ['kode_arsip' => $pengajuan->kode],
                [
                    'pengajuan_surat_id' => $pengajuan->id,
                    'nomor_surat' => $nomorSurat,
                    'jenis_surat' => $pengajuan->jenisSurat->nama,
                    'nama_pemohon' => $pengajuan->nama_pemohon,
                    'nik_pemohon' => $pengajuan->nik_pemohon,
                    'diverifikasi_oleh' => $pengajuan->verifikator?->name ?? $user->name,
                    'disetujui_oleh' => $pengajuan->penyetuju?->name ?? 'Kepala Desa',
                    'signature_path' => $pengajuan->signature_path,
                    'tanggal_terbit' => $terbit->toDateString(),
                    'tanggal_retensi' => $terbit->copy()->addYears($retensiTahun)->toDateString(),
                    'ringkasan_dokumen' => "Keperluan: {$pengajuan->keperluan}. Alamat: {$pengajuan->alamat_pemohon}",
                ]
            );

            AktivitasLog::record(
                $user,
                "Menerbitkan & mengarsipkan {$pengajuan->kode} ({$nomorSurat}) milik {$pengajuan->nama_pemohon}",
                $pengajuan->kode,
                'terbit'
            );
        });

        return redirect()
            ->route('petugas.antrean')
            ->with('success', "Surat {$pengajuan->kode} berhasil diterbitkan, dikirim ke pemohon, dan disimpan ke Arsip (retensi 10 tahun).");
    }
}
