<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama');
            $table->string('judul_dokumen');
            $table->text('deskripsi')->nullable();
            $table->text('persyaratan')->nullable();
            $table->string('ikon', 60)->default('bi-file-earmark-text');
            $table->string('warna', 20)->default('green');
            $table->string('prefix_nomor', 20)->default('470');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
