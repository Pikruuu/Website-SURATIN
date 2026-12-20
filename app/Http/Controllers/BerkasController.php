<?php

namespace App\Http\Controllers;

use App\Models\BerkasLampiran;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class BerkasController extends Controller
{
    public function show(Request $request, BerkasLampiran $berkas): Response
    {
        $berkas->loadMissing('pengajuan');
        $user = $request->user();

        abort_unless(
            $user->id === $berkas->pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'),
            403
        );

        abort_unless(Storage::disk('local')->exists($berkas->path), 404, 'Berkas tidak ditemukan.');

        $fullPath = Storage::disk('local')->path($berkas->path);

        return response()->file($fullPath, [
            'Content-Type' => $berkas->mime_type,
            'Content-Disposition' => 'inline; filename="'.addslashes($berkas->nama_asli).'"',
        ]);
    }

    public function download(Request $request, BerkasLampiran $berkas): Response
    {
        $berkas->loadMissing('pengajuan');
        $user = $request->user();

        abort_unless(
            $user->id === $berkas->pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'),
            403
        );

        abort_unless(Storage::disk('local')->exists($berkas->path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->download($berkas->path, $berkas->nama_asli);
    }

    public function signature(Request $request, PengajuanSurat $pengajuan): Response
    {
        $user = $request->user();

        abort_unless(
            $user->id === $pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'),
            403
        );

        abort_unless(
            $pengajuan->signature_path && Storage::disk('local')->exists($pengajuan->signature_path),
            404,
            'Tanda tangan tidak ditemukan.'
        );

        return response()->file(Storage::disk('local')->path($pengajuan->signature_path), [
            'Content-Type' => 'image/png',
        ]);
    }
}
