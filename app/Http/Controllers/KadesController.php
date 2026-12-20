<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\PengajuanSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KadesController extends Controller
{
    public function index(): View
    {
        $applications = PengajuanSurat::with(['jenisSurat', 'verifikator'])
            ->latest('tanggal_pengajuan')
            ->get();

        $counts = [
            'waiting' => $applications->where('status', PengajuanSurat::STATUS_DITERUSKAN)->count(),
            'approved' => $applications->where('status', PengajuanSurat::STATUS_DISETUJUI)->count(),
            'completed' => $applications->where('status', PengajuanSurat::STATUS_SELESAI)->count(),
            'rejected' => $applications->where('status', PengajuanSurat::STATUS_DITOLAK)->count(),
            'total' => $applications->count(),
        ];

        $approvedTotal = $counts['approved'] + $counts['completed'];

        $payload = $applications->map(fn (PengajuanSurat $p) => [
            'id' => $p->id,
            'kode' => $p->kode,
            'type' => $p->jenisSurat->nama,
            'person' => $p->nama_pemohon,
            'initials' => $p->initials,
            'nik' => $p->nik_pemohon,
            'date' => ($p->diverifikasi_pada ?? $p->tanggal_pengajuan)?->locale('id')->translatedFormat('d F Y') ?? '-',
            'status' => match ($p->status) {
                PengajuanSurat::STATUS_DITERUSKAN => 'forwarded',
                PengajuanSurat::STATUS_MENUNGGU => 'review',
                PengajuanSurat::STATUS_DISETUJUI => 'approved',
                PengajuanSurat::STATUS_SELESAI => 'completed',
                PengajuanSurat::STATUS_DITOLAK => 'rejected',
                default => 'review',
            },
            'icon' => $p->jenisSurat->ikon ?? 'bi-file-earmark-text',
            'url' => route('kades.tinjau', $p),
        ])->values();

        return view('kades.approval', compact('counts', 'approvedTotal', 'payload'));
    }

    public function tinjau(PengajuanSurat $pengajuan): View
    {
        $pengajuan->load(['jenisSurat', 'lampiran', 'verifikator', 'penyetuju', 'arsip']);
        $waitingCount = PengajuanSurat::where('status', PengajuanSurat::STATUS_DITERUSKAN)->count();

        return view('kades.tinjau', compact('pengajuan', 'waitingCount'));
    }

    public function setujui(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== PengajuanSurat::STATUS_DITERUSKAN) {
            return back()->with('error', 'Hanya pengajuan yang sudah diverifikasi petugas yang dapat disetujui.');
        }

        $validated = $request->validate([
            'catatan_kades' => ['nullable', 'string', 'max:1000'],
            'signature_data' => ['required', 'string'],
        ], [
            'signature_data.required' => 'Tanda tangan digital wajib dibubuhkan sebelum menyetujui.',
        ]);

        $raw = $validated['signature_data'];
        if (! str_starts_with($raw, 'data:image/png;base64,')) {
            return back()->with('error', 'Format tanda tangan digital tidak valid.');
        }

        $decoded = base64_decode(substr($raw, strlen('data:image/png;base64,')), true);
        if ($decoded === false || strlen($decoded) < 100 || strlen($decoded) > 2 * 1024 * 1024) {
            return back()->with('error', 'Data tanda tangan tidak valid atau terlalu besar.');
        }

        $signaturePath = "signatures/{$pengajuan->kode}.png";
        Storage::disk('local')->put($signaturePath, $decoded);

        $user = $request->user();

        $pengajuan->update([
            'status' => PengajuanSurat::STATUS_DISETUJUI,
            'catatan_kades' => $validated['catatan_kades'] ?: 'Disetujui dan ditandatangani oleh Kepala Desa.',
            'signature_path' => $signaturePath,
            'disetujui_oleh' => $user->id,
            'disetujui_pada' => now(),
        ]);

        AktivitasLog::record(
            $user,
            "Menyetujui dan menandatangani {$pengajuan->kode} milik {$pengajuan->nama_pemohon}",
            $pengajuan->kode,
            'approval'
        );

        return redirect()
            ->route('kades.approval')
            ->with('success', "Surat {$pengajuan->kode} berhasil disetujui dan ditandatangani digital. Siap diterbitkan oleh petugas.");
    }

    public function tolak(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== PengajuanSurat::STATUS_DITERUSKAN) {
            return back()->with('error', 'Pengajuan ini tidak dalam status menunggu persetujuan Kepala Desa.');
        }

        $validated = $request->validate([
            'catatan_kades' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_kades.required' => 'Alasan penolakan wajib diisi.',
            'catatan_kades.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $user = $request->user();

        $pengajuan->update([
            'status' => PengajuanSurat::STATUS_DITOLAK,
            'catatan_kades' => $validated['catatan_kades'],
            'catatan_penolakan' => $validated['catatan_kades'],
            'ditolak_oleh' => $user->id,
            'ditolak_pada' => now(),
        ]);

        AktivitasLog::record(
            $user,
            "Menolak pengajuan {$pengajuan->kode} milik {$pengajuan->nama_pemohon}",
            $pengajuan->kode,
            'tolak'
        );

        return redirect()
            ->route('kades.approval')
            ->with('success', "Pengajuan {$pengajuan->kode} ditolak dan dikembalikan untuk revisi.");
    }
}
