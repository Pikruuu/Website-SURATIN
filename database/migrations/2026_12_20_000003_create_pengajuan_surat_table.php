<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jenis_surat_id')->constrained('jenis_surat')->restrictOnDelete();
            $table->string('nama_pemohon');
            $table->string('nik_pemohon', 16);
            $table->text('alamat_pemohon');
            $table->string('telepon_pemohon', 30);
            $table->string('email_pemohon')->nullable();
            $table->string('keperluan')->default('Administrasi Kependudukan');
            $table->string('status', 20)->default('menunggu')->index();
            $table->string('nomor_surat', 80)->nullable()->unique();
            $table->text('catatan_petugas')->nullable();
            $table->text('catatan_kades')->nullable();
            $table->text('catatan_penolakan')->nullable();
            $table->json('checklist_json')->nullable();
            $table->string('signature_path')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('disetujui_pada')->nullable();
            $table->foreignId('diterbitkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->foreignId('ditolak_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditolak_pada')->nullable();
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};
