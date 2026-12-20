<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\BerkasLampiran;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WargaController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $query = PengajuanSurat::with('jenisSurat')->where('user_id', $user->id);

        $total = (clone $query)->count();
        $menunggu = (clone $query)->where('status', PengajuanSurat::STATUS_MENUNGGU)->count();
        $proses = (clone $query)->whereIn('status', [
            PengajuanSurat::STATUS_MENUNGGU,
            PengajuanSurat::STATUS_DITERUSKAN,
            PengajuanSurat::STATUS_DISETUJUI,
        ])->count();
        $selesai = (clone $query)->where('status', PengajuanSurat::STATUS_SELESAI)->count();
        $ditolak = (clone $query)->where('status', PengajuanSurat::STATUS_DITOLAK)->count();

        $terbaru = (clone $query)->latest('tanggal_pengajuan')->first();
        $daftarPengajuan = (clone $query)->latest('tanggal_pengajuan')->limit(8)->get();
        $layananSurat = JenisSurat::where('is_active', true)->orderBy('id')->get();

        $hour = (int) now()->format('G');
        $sapaan = match (true) {
            $hour < 11 => 'SELAMAT PAGI',
            $hour < 15 => 'SELAMAT SIANG',
            $hour < 18 => 'SELAMAT SORE',
            default => 'SELAMAT MALAM',
        };

        $namaDepan = mb_strtoupper(explode(' ', trim($user->name))[0] ?? $user->name);

        return view('warga.dashboard', compact(
            'user',
            'total',
            'menunggu',
            'proses',
            'selesai',
            'ditolak',
            'terbaru',
            'daftarPengajuan',
            'layananSurat',
            'sapaan',
            'namaDepan'
        ));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $jenisSuratList = JenisSurat::where('is_active', true)->orderBy('id')->get();
        $selectedJenis = $request->query('jenis');

        return view('warga.ajukan', compact('user', 'jenisSuratList', 'selectedJenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_surat_id' => ['required', Rule::exists('jenis_surat', 'id')->where('is_active', true)],
            'nama_pemohon' => ['required', 'string', 'min:3', 'max:255'],
            'nik_pemohon' => ['required', 'digits:16'],
            'alamat_pemohon' => ['required', 'string', 'min:5', 'max:500'],
            'telepon_pemohon' => ['required', 'string', 'min:8', 'max:30'],
            'email_pemohon' => ['nullable', 'email', 'max:255'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'berkas_tambahan.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'pernyataan' => ['accepted'],
        ], [
            'jenis_surat_id.required' => 'Jenis surat wajib dipilih.',
            'nama_pemohon.required' => 'Nama lengkap pemohon wajib diisi.',
            'nik_pemohon.required' => 'NIK wajib diisi.',
            'nik_pemohon.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'alamat_pemohon.required' => 'Alamat domisili wajib diisi.',
            'telepon_pemohon.required' => 'No. Handphone wajib diisi.',
            'berkas.required' => 'Berkas pendukung wajib diunggah.',
            'berkas.mimes' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
            'pernyataan.accepted' => 'Anda harus menyetujui pernyataan kebenaran data.',
        ]);

        $user = $request->user();
        $jenisSurat = JenisSurat::where('is_active', true)->findOrFail($validated['jenis_surat_id']);

        $pengajuan = DB::transaction(function () use ($request, $validated, $user, $jenisSurat) {
            $kode = PengajuanSurat::generateKode();

            $pengajuan = PengajuanSurat::create([
                'kode' => $kode,
                'user_id' => $user->id,
                'jenis_surat_id' => $jenisSurat->id,
                'nama_pemohon' => $validated['nama_pemohon'],
                'nik_pemohon' => $validated['nik_pemohon'],
                'alamat_pemohon' => $validated['alamat_pemohon'],
                'telepon_pemohon' => $validated['telepon_pemohon'],
                'email_pemohon' => $validated['email_pemohon'] ?? $user->email,
                'keperluan' => $validated['keperluan'] ?: 'Administrasi Kependudukan',
                'status' => PengajuanSurat::STATUS_MENUNGGU,
                'tanggal_pengajuan' => now(),
            ]);

            $files = [$request->file('berkas')];
            if ($request->hasFile('berkas_tambahan')) {
                foreach ($request->file('berkas_tambahan') as $extra) {
                    if ($extra) {
                        $files[] = $extra;
                    }
                }
            }

            foreach ($files as $file) {
                $path = $file->store("lampiran/{$kode}", 'local');
                BerkasLampiran::create([
                    'pengajuan_surat_id' => $pengajuan->id,
                    'nama_asli' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                    'ukuran_bytes' => $file->getSize() ?: 0,
                ]);
            }

            AktivitasLog::record(
                $user,
                "Mengajukan {$jenisSurat->nama}",
                $kode,
                'pengajuan'
            );

            return $pengajuan;
        });

        return redirect()
            ->route('warga.lacak')
            ->with('success', "Pengajuan {$pengajuan->kode} ({$jenisSurat->nama}) berhasil dikirim dan menunggu verifikasi petugas.");
    }

    public function lacak(Request $request): View
    {
        $user = $request->user();
        $pengajuanList = PengajuanSurat::with(['jenisSurat', 'verifikator', 'penyetuju', 'arsip'])
            ->where('user_id', $user->id)
            ->latest('tanggal_pengajuan')
            ->get();

        $counts = [
            'all' => $pengajuanList->count(),
            'waiting' => $pengajuanList->where('status', PengajuanSurat::STATUS_MENUNGGU)->count(),
            'verified' => $pengajuanList->where('status', PengajuanSurat::STATUS_DITERUSKAN)->count(),
            'approved' => $pengajuanList->where('status', PengajuanSurat::STATUS_DISETUJUI)->count(),
            'done' => $pengajuanList->where('status', PengajuanSurat::STATUS_SELESAI)->count(),
            'rejected' => $pengajuanList->where('status', PengajuanSurat::STATUS_DITOLAK)->count(),
        ];

        $sedangDiproses = $counts['waiting'] + $counts['verified'] + $counts['approved'];

        return view('warga.lacak', compact('user', 'pengajuanList', 'counts', 'sedangDiproses'));
    }

    public function timeline(Request $request, PengajuanSurat $pengajuan): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->id === $pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'), 403);

        $pengajuan->load(['jenisSurat', 'lampiran', 'verifikator', 'penyetuju', 'penerbit', 'arsip']);

        return response()->json([
            'id' => $pengajuan->id,
            'kode' => $pengajuan->kode,
            'jenis' => $pengajuan->jenisSurat->nama,
            'nomor_surat' => $pengajuan->nomor_surat,
            'status' => $pengajuan->status,
            'status_label' => $pengajuan->status_label,
            'progress' => $pengajuan->progress_percent,
            'catatan_petugas' => $pengajuan->catatan_petugas,
            'catatan_kades' => $pengajuan->catatan_kades,
            'catatan_penolakan' => $pengajuan->catatan_penolakan,
            'tanggal_pengajuan' => $pengajuan->tanggal_pengajuan?->locale('id')->translatedFormat('d F Y, H.i').' WIB',
            'timeline' => $pengajuan->buildTimeline(),
            'can_download' => $pengajuan->status === PengajuanSurat::STATUS_SELESAI,
            'download_url' => $pengajuan->status === PengajuanSurat::STATUS_SELESAI
                ? route('surat.download', $pengajuan)
                : null,
            'print_url' => $pengajuan->status === PengajuanSurat::STATUS_SELESAI
                ? route('surat.cetak', $pengajuan)
                : null,
            'lampiran' => $pengajuan->lampiran->map(fn (BerkasLampiran $b) => [
                'id' => $b->id,
                'nama' => $b->nama_asli,
                'ukuran' => $b->ukuran_label,
                'url' => route('berkas.show', $b),
            ]),
        ]);
    }

    public function cetak(Request $request, PengajuanSurat $pengajuan): View
    {
        $user = $request->user();
        abort_unless($user->id === $pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'), 403);

        $pengajuan->load(['jenisSurat', 'verifikator', 'penyetuju', 'arsip']);

        return view('surat.cetak', [
            'pengajuan' => $pengajuan,
            'config' => config('suratin'),
        ]);
    }

    public function download(Request $request, PengajuanSurat $pengajuan): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->id === $pengajuan->user_id || $user->hasRole('petugas', 'kades', 'admin'), 403);
        abort_unless($pengajuan->status === PengajuanSurat::STATUS_SELESAI, 404, 'Surat belum diterbitkan.');

        $pengajuan->load(['jenisSurat', 'verifikator', 'penyetuju', 'arsip']);
        $retensi = $pengajuan->arsip?->tanggal_retensi?->locale('id')->translatedFormat('d F Y') ?? '-';
        $terbit = $pengajuan->diterbitkan_pada?->locale('id')->translatedFormat('d F Y') ?? '-';

        $content = implode("\n", [
            'SURATIN — Sistem Urusan Administrasi Terintegrasi',
            config('suratin.kelurahan').' · '.config('suratin.kecamatan').' · '.config('suratin.kota'),
            '====================================================',
            'Jenis Surat       : '.$pengajuan->jenisSurat->nama,
            'Nomor Surat       : '.($pengajuan->nomor_surat ?? '-'),
            'Kode Pengajuan    : '.$pengajuan->kode,
            'Pemohon           : '.$pengajuan->nama_pemohon,
            'NIK Pemohon       : '.$pengajuan->nik_pemohon,
            'Alamat            : '.$pengajuan->alamat_pemohon,
            'Keperluan         : '.$pengajuan->keperluan,
            'Tanggal Terbit    : '.$terbit,
            'Masa Retensi s/d  : '.$retensi,
            'Diverifikasi Oleh : '.($pengajuan->verifikator?->name ?? '-'),
            'Disetujui Oleh    : '.($pengajuan->penyetuju?->name ?? '-'),
            '====================================================',
            'Dokumen ini diterbitkan secara resmi melalui sistem SURATIN.',
        ])."\n";

        $filename = $pengajuan->kode.'.txt';

        return response()->streamDownload(function () use ($content): void {
            echo $content;
        }, $filename, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
