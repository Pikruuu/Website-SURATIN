<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalPengguna = User::count();
        $totalPengajuan = PengajuanSurat::count();
        $antreanVerifikasi = PengajuanSurat::where('status', PengajuanSurat::STATUS_MENUNGGU)->count();
        $totalArsip = ArsipSurat::count();

        // Determine the latest 6 months anchored to latest submission (or current month if empty)
        $latestSubmission = PengajuanSurat::max('tanggal_pengajuan');
        $anchor = $latestSubmission ? Carbon::parse($latestSubmission)->startOfMonth() : now()->startOfMonth();

        $monthlyChart = [];
        $total6Bulan = 0;
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = $anchor->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $rows = PengajuanSurat::whereBetween('tanggal_pengajuan', [$monthStart, $monthEnd])->get();
            $total = $rows->count();
            $ditolak = $rows->where('status', PengajuanSurat::STATUS_DITOLAK)->count();
            $total6Bulan += $total;

            $monthlyChart[] = [
                'bulan' => $monthStart->locale('id')->translatedFormat('M'),
                'total' => $total,
                'ditolak' => $ditolak,
            ];
        }

        $statusDistribution = [
            ['status' => 'selesai', 'label' => 'Surat Selesai', 'jumlah' => PengajuanSurat::where('status', PengajuanSurat::STATUS_SELESAI)->count(), 'tone' => 'green'],
            ['status' => 'disetujui', 'label' => 'Disetujui', 'jumlah' => PengajuanSurat::where('status', PengajuanSurat::STATUS_DISETUJUI)->count(), 'tone' => 'teal'],
            ['status' => 'terverifikasi', 'label' => 'Terverifikasi', 'jumlah' => PengajuanSurat::where('status', PengajuanSurat::STATUS_DITERUSKAN)->count(), 'tone' => 'blue'],
            ['status' => 'menunggu', 'label' => 'Menunggu', 'jumlah' => $antreanVerifikasi, 'tone' => 'orange'],
            ['status' => 'ditolak', 'label' => 'Ditolak', 'jumlah' => PengajuanSurat::where('status', PengajuanSurat::STATUS_DITOLAK)->count(), 'tone' => 'red'],
        ];

        $dashboardData = [
            'stats' => [
                ['label' => 'Total Pengguna', 'value' => $totalPengguna, 'badge' => '4 peran', 'badgeTone' => 'green', 'iconKey' => 'users'],
                ['label' => 'Total Pengajuan', 'value' => $totalPengajuan, 'badge' => "{$total6Bulan} dalam 6 bln", 'badgeTone' => 'green', 'iconKey' => 'document'],
                ['label' => 'Antrean Verifikasi', 'value' => $antreanVerifikasi, 'badge' => 'Perlu aksi', 'badgeTone' => 'orange', 'iconKey' => 'clock'],
                ['label' => 'Surat Terbit', 'value' => $totalArsip, 'badge' => "{$totalArsip} arsip", 'badgeTone' => 'green', 'iconKey' => 'archive'],
            ],
            'monthlyChart' => $monthlyChart,
            'total6Bulan' => $total6Bulan,
            'statusDistribution' => $statusDistribution,
            'totalPengajuan' => $totalPengajuan,
            'activities' => AktivitasLog::latest('created_at')->limit(7)->get()->map(fn (AktivitasLog $a) => [
                'id' => $a->id,
                'aktor' => $a->aktor,
                'peranAktor' => $a->peran_aktor,
                'aksi' => $a->aksi,
                'suratTerkait' => $a->kode_surat,
                'waktuLabel' => $a->created_at?->locale('id')->diffForHumans() ?? '-',
                'isApproval' => $a->tipe === 'approval',
            ])->values(),
            'systemHealth' => [
                'database' => 'Terhubung',
                'totalArsip' => $totalArsip,
                'retensiTahun' => (int) config('suratin.retensi_tahun', 10),
            ],
        ];

        return view('admin.dashboard', [
            'dashboardData' => $dashboardData,
            'menungguCount' => $antreanVerifikasi,
        ]);
    }

    public function usersIndex(): View
    {
        $menungguCount = PengajuanSurat::where('status', PengajuanSurat::STATUS_MENUNGGU)->count();
        $users = $this->getUsersPayload();

        return view('admin.pengguna', [
            'usersPayload' => $users,
            'currentUserId' => auth()->id(),
            'menungguCount' => $menungguCount,
        ]);
    }

    public function usersList(): JsonResponse
    {
        return response()->json([
            'data' => $this->getUsersPayload(),
        ]);
    }

    public function usersStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'role' => ['required', Rule::in(['warga', 'petugas', 'kades', 'admin'])],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.min' => 'Nama minimal 3 huruf.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'email.email' => 'Format email salah.',
            'email.unique' => 'Email sudah dipakai.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        AktivitasLog::record($request->user(), "Menambahkan pengguna baru: {$user->name} ({$user->role_label})", null, 'user');

        return response()->json([
            'message' => "{$user->name} berhasil dibuat.",
            'data' => $this->formatUser($user->loadCount('pengajuanSurat')),
        ], 201);
    }

    public function usersUpdate(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'role' => ['required', Rule::in(['warga', 'petugas', 'kades', 'admin'])],
        ], [
            'name.min' => 'Nama minimal 3 huruf.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah digunakan akun lain.',
            'email.email' => 'Format email salah.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($validated);

        AktivitasLog::record($request->user(), "Memperbarui data pengguna: {$user->name}", null, 'user');

        return response()->json([
            'message' => "Data {$user->name} berhasil diubah.",
            'data' => $this->formatUser($user->fresh()->loadCount('pengajuanSurat')),
        ]);
    }

    public function usersResetPassword(Request $request, User $user): JsonResponse
    {
        $defaultPass = (string) config('suratin.default_reset_password', 'kelurahan123');
        $user->update(['password' => Hash::make($defaultPass)]);

        AktivitasLog::record($request->user(), "Mereset kata sandi pengguna: {$user->name}", null, 'user');

        return response()->json([
            'message' => "Kata sandi {$user->name} berhasil direset menjadi {$defaultPass}.",
        ]);
    }

    public function usersDestroy(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Akun sendiri tidak bisa dihapus.'], 422);
        }

        $name = $user->name;
        $user->delete();

        AktivitasLog::record($request->user(), "Menghapus akun pengguna: {$name}", null, 'user');

        return response()->json([
            'message' => "Akun {$name} telah dihapus.",
        ]);
    }

    public function laporanIndex(): View
    {
        $menungguCount = PengajuanSurat::where('status', PengajuanSurat::STATUS_MENUNGGU)->count();
        $jenisList = JenisSurat::where('is_active', true)->orderBy('nama')->get();

        $minDate = PengajuanSurat::min('tanggal_pengajuan');
        $maxDate = PengajuanSurat::max('tanggal_pengajuan');

        $defaultStart = $minDate ? Carbon::parse($minDate)->format('Y-m-d') : now()->subMonths(6)->format('Y-m-d');
        $defaultEnd = $maxDate ? Carbon::parse($maxDate)->format('Y-m-d') : now()->format('Y-m-d');

        $allSurat = PengajuanSurat::with('jenisSurat')
            ->latest('tanggal_pengajuan')
            ->get()
            ->map(fn (PengajuanSurat $p) => [
                'kode' => $p->kode,
                'nama' => $p->nama_pemohon,
                'nik' => $p->nik_pemohon,
                'jenis' => $p->jenisSurat->nama,
                'ikon' => $p->jenisSurat->ikon ?? 'bi-file-earmark-text',
                'tanggal' => $p->tanggal_pengajuan?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'status' => $p->status,
                'nomor' => $p->nomor_surat ?? '-',
            ])->values();

        return view('admin.laporan', compact(
            'menungguCount',
            'jenisList',
            'defaultStart',
            'defaultEnd',
            'allSurat'
        ));
    }

    public function laporanExportCsv(Request $request): StreamedResponse
    {
        $mulai = $request->query('mulai');
        $akhir = $request->query('akhir');
        $jenis = (string) $request->query('jenis', 'semua');
        $status = (string) $request->query('status', 'semua');

        $query = PengajuanSurat::with('jenisSurat')->latest('tanggal_pengajuan');

        if ($mulai) {
            $query->whereDate('tanggal_pengajuan', '>=', $mulai);
        }
        if ($akhir) {
            $query->whereDate('tanggal_pengajuan', '<=', $akhir);
        }
        if ($jenis !== 'semua' && $jenis !== '') {
            $query->whereHas('jenisSurat', fn ($q) => $q->where('nama', $jenis));
        }
        if ($status !== 'semua' && $status !== '') {
            $query->where('status', $status);
        }

        $rows = $query->get();

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode', 'Pemohon', 'NIK', 'Jenis Surat', 'Tanggal', 'Status', 'Nomor Surat'], ';');

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->kode,
                    $row->nama_pemohon,
                    "'{$row->nik_pemohon}",
                    $row->jenisSurat->nama,
                    $row->tanggal_pengajuan?->format('d/m/Y') ?? '-',
                    $row->status_label,
                    $row->nomor_surat ?? '-',
                ], ';');
            }
            fclose($out);
        }, 'laporan-surat.csv', [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getUsersPayload(): array
    {
        return User::withCount('pengajuanSurat')
            ->orderBy('name')
            ->get()
            ->map(fn (User $u) => $this->formatUser($u))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUser(User $u): array
    {
        return [
            'id' => $u->id,
            'nama' => $u->name,
            'nik' => $u->nik ?? '-',
            'email' => $u->email,
            'phone' => $u->phone ?? '',
            'address' => $u->address ?? '',
            'role' => $u->role,
            'initials' => $u->initials,
            'pengajuan' => (int) ($u->pengajuan_surat_count ?? 0),
            'tglDaftar' => $u->created_at?->locale('id')->translatedFormat('d F Y') ?? '-',
        ];
    }
}
