<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_surat_id')->nullable()->constrained('pengajuan_surat')->nullOnDelete();
            $table->string('kode_arsip', 30)->unique();
            $table->string('nomor_surat', 80)->unique();
            $table->string('jenis_surat');
            $table->string('nama_pemohon');
            $table->string('nik_pemohon', 16);
            $table->string('diverifikasi_oleh')->nullable();
            $table->string('disetujui_oleh')->nullable();
            $table->string('signature_path')->nullable();
            $table->date('tanggal_terbit');
            $table->date('tanggal_retensi')->index();
            $table->text('ringkasan_dokumen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_surat');
    }
};
