<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\KadesController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil pengguna (semua peran)
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // Akses surat, timeline, cetak, unduh, berkas lampiran, tanda tangan (otorisasi dicek di controller)
    Route::get('/surat/{pengajuan}/timeline', [WargaController::class, 'timeline'])->name('surat.timeline');
    Route::get('/surat/{pengajuan}/cetak', [WargaController::class, 'cetak'])->name('surat.cetak');
    Route::get('/surat/{pengajuan}/download', [WargaController::class, 'download'])->name('surat.download');
    Route::get('/surat/{pengajuan}/signature', [BerkasController::class, 'signature'])->name('surat.signature');
    Route::get('/berkas/{berkas}', [BerkasController::class, 'show'])->name('berkas.show');
    Route::get('/berkas/{berkas}/download', [BerkasController::class, 'download'])->name('berkas.download');

    // Portal Warga
    Route::middleware('role:warga,admin')->prefix('warga')->name('warga.')->group(function (): void {
        Route::get('/dashboard', [WargaController::class, 'dashboard'])->name('dashboard');
        Route::get('/ajukan-surat', [WargaController::class, 'create'])->name('ajukan');
        Route::post('/ajukan-surat', [WargaController::class, 'store'])->name('ajukan.store');
        Route::get('/lacak-surat', [WargaController::class, 'lacak'])->name('lacak');
    });

    // Petugas Kelurahan (Kepala Desa juga dapat melihat Dashboard & Antrean Petugas)
    Route::middleware('role:petugas,kades,admin')->prefix('petugas')->name('petugas.')->group(function (): void {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
        Route::get('/verifikasi', [PetugasController::class, 'antrean'])->name('antrean');
        Route::get('/verifikasi/{pengajuan}', [PetugasController::class, 'detail'])->name('detail');
    });

    Route::middleware('role:petugas,admin')->prefix('petugas')->name('petugas.')->group(function (): void {
        Route::post('/verifikasi/{pengajuan}/teruskan', [PetugasController::class, 'teruskan'])->name('teruskan');
        Route::post('/verifikasi/{pengajuan}/tolak', [PetugasController::class, 'tolak'])->name('tolak');
        Route::post('/verifikasi/{pengajuan}/terbitkan', [PetugasController::class, 'terbitkan'])->name('terbitkan');
    });

    // Kepala Desa
    Route::middleware('role:kades,admin')->prefix('kades')->name('kades.')->group(function (): void {
        Route::get('/approval', [KadesController::class, 'index'])->name('approval');
        Route::get('/approval/{pengajuan}', [KadesController::class, 'tinjau'])->name('tinjau');
        Route::post('/approval/{pengajuan}/setujui', [KadesController::class, 'setujui'])->name('setujui');
        Route::post('/approval/{pengajuan}/tolak', [KadesController::class, 'tolak'])->name('tolak');
    });

    // Arsip Surat
    Route::middleware('role:petugas,kades,admin')->group(function (): void {
        Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
        Route::get('/arsip/data', [ArsipController::class, 'data'])->name('arsip.data');
        Route::get('/arsip/{arsip}/download', [ArsipController::class, 'download'])->name('arsip.download');
        Route::get('/arsip/{arsip}/signature', [ArsipController::class, 'signature'])->name('arsip.signature');
        Route::delete('/arsip/{arsip}', [ArsipController::class, 'destroy'])->name('arsip.destroy');
        Route::delete('/arsip-kedaluwarsa', [ArsipController::class, 'destroyExpired'])->name('arsip.destroy-expired');
    });

    // Admin Sistem (Dashboard & Laporan juga dapat dilihat Kepala Desa)
    Route::middleware('role:admin,kades')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [AdminController::class, 'laporanIndex'])->name('laporan');
        Route::get('/laporan/export-csv', [AdminController::class, 'laporanExportCsv'])->name('laporan.csv');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/pengguna', [AdminController::class, 'usersIndex'])->name('pengguna');
        Route::get('/pengguna/list', [AdminController::class, 'usersList'])->name('pengguna.list');
        Route::post('/pengguna', [AdminController::class, 'usersStore'])->name('pengguna.store');
        Route::put('/pengguna/{user}', [AdminController::class, 'usersUpdate'])->name('pengguna.update');
        Route::post('/pengguna/{user}/reset-password', [AdminController::class, 'usersResetPassword'])->name('pengguna.reset');
        Route::delete('/pengguna/{user}', [AdminController::class, 'usersDestroy'])->name('pengguna.destroy');
    });
});
