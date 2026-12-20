<?php

namespace Database\Seeders;

use App\Models\AktivitasLog;
use App\Models\ArsipSurat;
use App\Models\BerkasLampiran;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = Hash::make('demo12345');

        $usersData = [
            ['name' => 'Budi Santoso', 'nik' => '3201010101010001', 'email' => 'budi.santoso@mail.com', 'phone' => '0812 3456 7890', 'address' => 'Jl. Melati No. 12, RT 03/RW 05, Kelurahan Sukamaju', 'role' => User::ROLE_WARGA, 'created_at' => '2025-09-09 08:30:00'],
            ['name' => 'Siti Aminah', 'nik' => '3201010101010002', 'email' => 'siti.aminah@kelurahan.go.id', 'phone' => '0812 2233 4455', 'address' => 'Jl. Merdeka No. 10, RT 01/RW 01, Kelurahan Sukamaju', 'role' => User::ROLE_PETUGAS, 'created_at' => '2024-12-03 09:00:00'],
            ['name' => 'H. Ahmad Wijaya', 'nik' => '3201010101010003', 'email' => 'ahmad.wijaya@kelurahan.go.id', 'phone' => '0811 1122 3344', 'address' => 'Jl. Kenanga No. 1, RT 01/RW 02, Kelurahan Sukamaju', 'role' => User::ROLE_KADES, 'created_at' => '2024-05-17 08:00:00'],
            ['name' => 'Rina Kartika', 'nik' => '3201010101010004', 'email' => 'rina.kartika@kelurahan.go.id', 'phone' => '0813 5566 7788', 'address' => 'Jl. Anggrek No. 5, RT 02/RW 01, Kelurahan Sukamaju', 'role' => User::ROLE_ADMIN, 'created_at' => '2024-08-25 08:15:00'],
            ['name' => 'Dewi Lestari', 'nik' => '3201010101010005', 'email' => 'dewi.lestari@mail.com', 'phone' => '0856 7788 9900', 'address' => 'Jl. Dahlia No. 8, RT 02/RW 04, Kelurahan Sukamaju', 'role' => User::ROLE_WARGA, 'created_at' => '2026-01-07 10:20:00'],
            ['name' => 'Agus Pratama', 'nik' => '3201010101010006', 'email' => 'agus.pratama@mail.com', 'phone' => '0878 1234 5678', 'address' => 'Jl. Flamboyan No. 3, RT 05/RW 03, Kelurahan Sukamaju', 'role' => User::ROLE_WARGA, 'created_at' => '2026-02-16 14:10:00'],
            ['name' => 'Nur Halimah', 'nik' => '3201010101010007', 'email' => 'nur.halimah@mail.com', 'phone' => '0823 9988 7766', 'address' => 'Jl. Cempaka No. 15, RT 02/RW 06, Kelurahan Sukamaju', 'role' => User::ROLE_WARGA, 'created_at' => '2026-04-17 09:40:00'],
            ['name' => 'Andi Saputra', 'nik' => '3201010101010008', 'email' => 'andi.saputra@kelurahan.go.id', 'phone' => '0812 9876 5432', 'address' => 'Jl. Mawar No. 4, RT 04/RW 02, Kelurahan Sukamaju', 'role' => User::ROLE_PETUGAS, 'created_at' => '2025-06-01 08:00:00'],
        ];

        $users = [];
        foreach ($usersData as $item) {
            $user = User::updateOrCreate(
                ['nik' => $item['nik']],
                [
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'phone' => $item['phone'],
                    'address' => $item['address'],
                    'role' => $item['role'],
                    'password' => $demoPassword,
                    'email_verified_at' => now(),
                ]
            );
            $user->forceFill(['created_at' => Carbon::parse($item['created_at'])])->saveQuietly();
            $users[$item['nik']] = $user;
        }

        $budi = $users['3201010101010001'];
        $siti = $users['3201010101010002'];
        $kades = $users['3201010101010003'];
        $dewi = $users['3201010101010005'];
        $agus = $users['3201010101010006'];
        $nur = $users['3201010101010007'];

        $jenisData = [
            [
                'kode' => 'KTP_BARU',
                'nama' => 'Surat Pengajuan KTP',
                'judul_dokumen' => 'SURAT PENGANTAR PENGAJUAN KTP',
                'deskripsi' => 'Pengantar pembuatan baru Kartu Tanda Penduduk (KTP) elektronik.',
                'persyaratan' => "Persyaratan Pengajuan KTP:\n- Fotokopi Kartu Keluarga (KK).\n- Fotokopi akta kelahiran atau ijazah (jika diperlukan).\n- Surat pengantar RT/RW jika dipersyaratkan.\n- Dokumen pendukung identitas lainnya.",
                'ikon' => 'bi-person-vcard',
                'warna' => 'blue',
                'prefix_nomor' => '474.1',
            ],
            [
                'kode' => 'KTP_UBAH',
                'nama' => 'Surat Pembaruan KTP',
                'judul_dokumen' => 'SURAT PENGANTAR PEMBARUAN KTP',
                'deskripsi' => 'Pengantar pembaruan data atau cetak ulang KTP elektronik.',
                'persyaratan' => "Persyaratan Pembaruan KTP:\n- Fotokopi Kartu Keluarga (KK).\n- KTP lama jika masih tersedia.\n- Surat keterangan kehilangan dari kepolisian jika KTP hilang.\n- Dokumen pendukung perubahan data identitas.",
                'ikon' => 'bi-arrow-clockwise',
                'warna' => 'orange',
                'prefix_nomor' => '474.1',
            ],
            [
                'kode' => 'KK_BARU',
                'nama' => 'Surat Pengajuan KK',
                'judul_dokumen' => 'SURAT PENGANTAR PENGAJUAN KK',
                'deskripsi' => 'Layanan pembuatan baru Kartu Keluarga (KK).',
                'persyaratan' => "Persyaratan Pengajuan KK:\n- Fotokopi KTP kepala keluarga dan anggota keluarga.\n- Buku nikah atau akta perkawinan jika sudah menikah.\n- Akta kelahiran anggota keluarga.\n- Surat pengantar RT/RW jika dipersyaratkan.",
                'ikon' => 'bi-people',
                'warna' => 'green',
                'prefix_nomor' => '474.2',
            ],
            [
                'kode' => 'KK_UBAH',
                'nama' => 'Surat Pembaruan KK',
                'judul_dokumen' => 'SURAT PENGANTAR PEMBARUAN KK',
                'deskripsi' => 'Layanan pembaruan data anggota pada Kartu Keluarga.',
                'persyaratan' => "Persyaratan Pembaruan KK:\n- Fotokopi KK lama.\n- Fotokopi KTP kepala keluarga.\n- Dokumen pendukung perubahan data (akta kelahiran, perkawinan, atau surat keterangan lainnya).",
                'ikon' => 'bi-arrow-repeat',
                'warna' => 'teal',
                'prefix_nomor' => '474.2',
            ],
            [
                'kode' => 'AKTA',
                'nama' => 'Surat Pengajuan Akta',
                'judul_dokumen' => 'SURAT PENGANTAR PENGAJUAN AKTA',
                'deskripsi' => 'Pengantar pembuatan Akta Kelahiran di Dukcapil.',
                'persyaratan' => "Persyaratan Pengajuan Akta Kelahiran:\n- Surat keterangan kelahiran dari rumah sakit, bidan, atau fasilitas kesehatan.\n- Fotokopi Kartu Keluarga (KK).\n- Fotokopi KTP orang tua.\n- Buku nikah atau akta perkawinan orang tua.",
                'ikon' => 'bi-file-earmark-text',
                'warna' => 'purple',
                'prefix_nomor' => '474.3',
            ],
            [
                'kode' => 'DOMISILI',
                'nama' => 'Surat Keterangan Domisili',
                'judul_dokumen' => 'SURAT KETERANGAN DOMISILI',
                'deskripsi' => 'Menerangkan tempat tinggal warga secara resmi.',
                'persyaratan' => "Persyaratan Surat Keterangan Domisili:\n- Fotokopi KTP pemohon.\n- Fotokopi Kartu Keluarga (KK).\n- Surat pengantar RT/RW setempat.\n- Bukti domisili/kontrak rumah bila bukan pemilik.",
                'ikon' => 'bi-house-door',
                'warna' => 'green',
                'prefix_nomor' => '470',
            ],
            [
                'kode' => 'USAHA',
                'nama' => 'Surat Keterangan Usaha',
                'judul_dokumen' => 'SURAT KETERANGAN USAHA',
                'deskripsi' => 'Keterangan resmi kepemilikan dan legalitas usaha.',
                'persyaratan' => "Persyaratan Surat Keterangan Usaha:\n- Fotokopi KTP dan KK pemohon.\n- Surat pengantar RT/RW.\n- Foto lokasi atau bukti kegiatan usaha.\n- Alamat lengkap dan jenis usaha.",
                'ikon' => 'bi-shop',
                'warna' => 'teal',
                'prefix_nomor' => '510',
            ],
            [
                'kode' => 'PINDAH',
                'nama' => 'Surat Keterangan Pindah',
                'judul_dokumen' => 'SURAT KETERANGAN PINDAH',
                'deskripsi' => 'Pengantar perpindahan domisili antar wilayah.',
                'persyaratan' => "Persyaratan Surat Keterangan Pindah:\n- KTP dan KK asli/fotokopi.\n- Surat pengantar RT/RW.\n- Alamat lengkap tujuan pindah.\n- Alasan kepindahan.",
                'ikon' => 'bi-geo-alt',
                'warna' => 'blue',
                'prefix_nomor' => '475',
            ],
            [
                'kode' => 'SKTM',
                'nama' => 'Surat Keterangan Tidak Mampu',
                'judul_dokumen' => 'SURAT KETERANGAN TIDAK MAMPU',
                'deskripsi' => 'Keterangan ekonomi untuk bantuan sosial atau pendidikan.',
                'persyaratan' => "Persyaratan SKTM:\n- Fotokopi KTP dan KK.\n- Surat pengantar RT/RW yang diketahui RW.\n- Surat pernyataan tidak mampu.\n- Dokumen keperluan (sekolah/rumah sakit/bantuan).",
                'ikon' => 'bi-heart',
                'warna' => 'orange',
                'prefix_nomor' => '460',
            ],
        ];

        $jenisMap = [];
        foreach ($jenisData as $item) {
            $jenis = JenisSurat::updateOrCreate(['kode' => $item['kode']], $item);
            $jenisMap[$item['kode']] = $jenis;
        }

        // Generate reusable sample PDF/text attachment file on local disk so preview works immediately
        Storage::disk('local')->makeDirectory('lampiran/seed');
        $samplePdfContent = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n4 0 obj << /Length 120 >> stream\nBT /F1 18 Tf 72 700 Td (SURATIN - Dokumen Lampiran Contoh) Tj 0 -30 Td /F1 12 Tf (Kelurahan Sukamaju - Kecamatan Cimahi Selatan) Tj ET\nendstream endobj\n5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000412 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n480\n%%EOF\n";
        $samplePdfPath = 'lampiran/seed/berkas-contoh.pdf';
        Storage::disk('local')->put($samplePdfPath, $samplePdfContent);

        // Create a clean SVG/PNG sample signature for approved/published seeded letters
        $sampleSigPath = 'signatures/kades-seed.png';
        if (! Storage::disk('local')->exists($sampleSigPath)) {
            $png = $this->generateSampleSignaturePng();
            if ($png !== null) {
                Storage::disk('local')->put($sampleSigPath, $png);
            }
        }

        $submissions = [
            // 4 Menunggu Verifikasi
            ['SRT-2026-0020', $nur, 'SKTM', '2026-11-03 09:15:00', 'menunggu', 'Pengajuan Beasiswa Pendidikan', null, null, null, null],
            ['SRT-2026-0004', $dewi, 'DOMISILI', '2026-11-02 10:20:00', 'menunggu', 'Persyaratan Melamar Pekerjaan', null, null, null, null],
            ['SRT-2026-0003', $budi, 'PINDAH', '2026-11-01 10:43:00', 'menunggu', 'Kepindahan Domisili ke Kota Bandung', null, null, null, null],
            ['SRT-2026-0005', $agus, 'SKTM', '2026-10-31 13:10:00', 'menunggu', 'Keringanan Biaya Kesehatan', null, null, null, null],

            // 3 Diteruskan ke Kades
            ['SRT-2026-0006', $nur, 'KTP_BARU', '2026-10-29 09:00:00', 'diteruskan', 'Pembuatan KTP baru', 'Berkas telah diperiksa dan dinyatakan lengkap.', null, null, null],
            ['SRT-2026-0007', $dewi, 'USAHA', '2026-10-27 11:30:00', 'diteruskan', 'Legalitas Usaha Kuliner Rumahan', 'Data KTP, KK, dan surat pengantar RT/RW sesuai.', null, null, null],
            ['SRT-2026-0008', $agus, 'DOMISILI', '2026-10-22 14:00:00', 'diteruskan', 'Administrasi Pembukaan Rekening', 'Seluruh dokumen terbaca jelas dan valid.', null, null, null],

            // 2 Disetujui Kades (siap terbit oleh Petugas)
            ['SRT-2026-0009', $nur, 'PINDAH', '2026-10-25 08:55:00', 'disetujui', 'Administrasi Kependudukan', 'Dokumen lengkap dan valid.', 'Disetujui untuk diterbitkan oleh petugas kelurahan.', null, null],
            ['SRT-2026-0010', $budi, 'KTP_UBAH', '2026-10-19 09:40:00', 'disetujui', 'Pembaruan Alamat KTP Elektronik', 'Lampiran KK lama dan KTP lama sesuai.', 'Silakan diterbitkan.', null, null],

            // 8 Surat Selesai (terarsip dengan nomor surat)
            ['SRT-2026-0018', $dewi, 'DOMISILI', '2026-10-04 08:30:00', 'selesai', 'Keperluan Administrasi Bank', 'Lengkap.', 'Disetujui.', null, '470/007/KEL-SKM/X/2026'],
            ['SRT-2026-0019', $agus, 'KTP_BARU', '2026-09-21 09:15:00', 'selesai', 'Perekaman KTP-el', 'Lengkap.', 'Disetujui.', null, '474.1/008/KEL-SKM/IX/2026'],
            ['SRT-2026-0002', $budi, 'USAHA', '2026-09-04 10:00:00', 'selesai', 'Pengajuan KUR Mikro', 'Lengkap.', 'Disetujui.', null, '510/006/KEL-SKM/IX/2026'],
            ['SRT-2026-0013', $nur, 'DOMISILI', '2026-08-27 11:10:00', 'selesai', 'Administrasi Sekolah Anak', 'Lengkap.', 'Disetujui.', null, '470/005/KEL-SKM/VIII/2026'],
            ['SRT-2026-0014', $dewi, 'KK_UBAH', '2026-08-12 08:45:00', 'selesai', 'Penambahan Anggota Keluarga', 'Lengkap.', 'Disetujui.', null, '474.2/004/KEL-SKM/VIII/2026'],
            ['SRT-2026-0001', $budi, 'DOMISILI', '2026-07-26 09:20:00', 'selesai', 'Persyaratan Kontrak Kerja', 'Lengkap.', 'Disetujui.', null, '470/003/KEL-SKM/VII/2026'],
            ['SRT-2026-0015', $agus, 'PINDAH', '2026-07-08 13:00:00', 'selesai', 'Pindah Antar Kecamatan', 'Lengkap.', 'Disetujui.', null, '475/002/KEL-SKM/VII/2026'],
            ['SRT-2026-0016', $nur, 'USAHA', '2026-06-08 10:30:00', 'selesai', 'Izin Usaha Toko Kelontong', 'Lengkap.', 'Disetujui.', null, '510/001/KEL-SKM/VI/2026'],

            // 3 Ditolak / Revisi
            ['SRT-2026-0011', $dewi, 'SKTM', '2026-10-09 09:00:00', 'ditolak', 'Bantuan Pendidikan', 'Surat pengantar RT/RW belum ditandatangani.', null, 'Mohon unggah ulang surat pengantar RT/RW yang sudah ditandatangani dan distempel.', null],
            ['SRT-2026-0012', $agus, 'USAHA', '2026-09-24 14:20:00', 'ditolak', 'Legalitas Usaha', 'Foto lokasi usaha tidak jelas.', null, 'Lampiran foto bukti usaha buram dan terpotong. Silakan ajukan ulang dengan berkas lebih jelas.', null],
            ['SRT-2026-0017', $budi, 'KK_UBAH', '2026-05-27 11:00:00', 'ditolak', 'Pembaruan Data KK', null, null, 'Dokumen pendukung perubahan data (akta kelahiran/buku nikah) belum dilampirkan.', null],
        ];

        $defaultChecklist = [
            'KTP dan Kartu Keluarga sesuai dengan data pemohon',
            'Seluruh dokumen pendukung terbaca jelas dan tidak terpotong',
            'Data formulir lengkap, konsisten, dan sesuai persyaratan',
            'Berkas memenuhi persyaratan khusus jenis surat',
        ];

        foreach ($submissions as $row) {
            [$kode, $pemohon, $jenisKode, $tglStr, $status, $keperluan, $catatanPetugas, $catatanKades, $catatanTolak, $nomorSurat] = $row;
            $tgl = Carbon::parse($tglStr);
            $jenis = $jenisMap[$jenisKode];

            $isVerified = in_array($status, ['diteruskan', 'disetujui', 'selesai'], true) || ($status === 'ditolak' && $catatanPetugas !== null);
            $isApproved = in_array($status, ['disetujui', 'selesai'], true);
            $isDone = $status === 'selesai';
            $isRejected = $status === 'ditolak';

            $pengajuan = PengajuanSurat::updateOrCreate(
                ['kode' => $kode],
                [
                    'user_id' => $pemohon->id,
                    'jenis_surat_id' => $jenis->id,
                    'nama_pemohon' => $pemohon->name,
                    'nik_pemohon' => $pemohon->nik,
                    'alamat_pemohon' => $pemohon->address ?? 'Kelurahan Sukamaju',
                    'telepon_pemohon' => $pemohon->phone ?? '081200000000',
                    'email_pemohon' => $pemohon->email,
                    'keperluan' => $keperluan,
                    'status' => $status,
                    'nomor_surat' => $nomorSurat,
                    'catatan_petugas' => $catatanPetugas,
                    'catatan_kades' => $catatanKades,
                    'catatan_penolakan' => $catatanTolak,
                    'checklist_json' => $isVerified ? $defaultChecklist : null,
                    'signature_path' => $isApproved && Storage::disk('local')->exists($sampleSigPath) ? $sampleSigPath : null,
                    'diverifikasi_oleh' => $isVerified ? $siti->id : null,
                    'diverifikasi_pada' => $isVerified ? $tgl->copy()->addDay() : null,
                    'disetujui_oleh' => $isApproved ? $kades->id : null,
                    'disetujui_pada' => $isApproved ? $tgl->copy()->addDays(2) : null,
                    'diterbitkan_oleh' => $isDone ? $siti->id : null,
                    'diterbitkan_pada' => $isDone ? $tgl->copy()->addDays(3) : null,
                    'ditolak_oleh' => $isRejected ? ($catatanPetugas ? $kades->id : $siti->id) : null,
                    'ditolak_pada' => $isRejected ? $tgl->copy()->addDay() : null,
                    'tanggal_pengajuan' => $tgl,
                ]
            );

            if ($pengajuan->lampiran()->count() === 0) {
                BerkasLampiran::create([
                    'pengajuan_surat_id' => $pengajuan->id,
                    'nama_asli' => 'ktp-dan-kk.pdf',
                    'path' => $samplePdfPath,
                    'mime_type' => 'application/pdf',
                    'ukuran_bytes' => strlen($samplePdfContent),
                ]);
                BerkasLampiran::create([
                    'pengajuan_surat_id' => $pengajuan->id,
                    'nama_asli' => 'surat-pengantar-rt.pdf',
                    'path' => $samplePdfPath,
                    'mime_type' => 'application/pdf',
                    'ukuran_bytes' => strlen($samplePdfContent),
                ]);
            }

            if ($isDone && $nomorSurat) {
                $terbit = $tgl->copy()->addDays(3)->startOfDay();
                ArsipSurat::updateOrCreate(
                    ['kode_arsip' => $kode],
                    [
                        'pengajuan_surat_id' => $pengajuan->id,
                        'nomor_surat' => $nomorSurat,
                        'jenis_surat' => $jenis->nama,
                        'nama_pemohon' => $pemohon->name,
                        'nik_pemohon' => $pemohon->nik,
                        'diverifikasi_oleh' => $siti->name,
                        'disetujui_oleh' => $kades->name,
                        'signature_path' => Storage::disk('local')->exists($sampleSigPath) ? $sampleSigPath : null,
                        'tanggal_terbit' => $terbit,
                        'tanggal_retensi' => $terbit->copy()->addYears(10),
                        'ringkasan_dokumen' => "Keperluan: {$keperluan}. Alamat: ".($pemohon->address ?? 'Kelurahan Sukamaju'),
                    ]
                );
            }
        }

        // 1 arsip kedaluwarsa (> 10 tahun) agar fitur pembersihan masa retensi dapat langsung diuji
        ArsipSurat::updateOrCreate(
            ['kode_arsip' => 'SRT-2015-0001'],
            [
                'pengajuan_surat_id' => null,
                'nomor_surat' => '470/001/KEL-SKM/V/2015',
                'jenis_surat' => 'Surat Keterangan Domisili',
                'nama_pemohon' => 'Budi Santoso',
                'nik_pemohon' => $budi->nik,
                'diverifikasi_oleh' => $siti->name,
                'disetujui_oleh' => $kades->name,
                'signature_path' => null,
                'tanggal_terbit' => Carbon::create(2015, 5, 10),
                'tanggal_retensi' => Carbon::create(2025, 5, 10),
                'ringkasan_dokumen' => 'Arsip lama melewati masa retensi 10 tahun untuk demo penghapusan arsip kedaluwarsa.',
            ]
        );

        if (AktivitasLog::count() === 0) {
            $logs = [
                [$nur, 'Mengajukan Surat Keterangan Tidak Mampu', 'SRT-2026-0020', 'pengajuan', '2026-11-03 09:15:00'],
                [$dewi, 'Mengajukan Surat Keterangan Domisili', 'SRT-2026-0004', 'pengajuan', '2026-11-02 10:20:00'],
                [$budi, 'Mengajukan Surat Keterangan Pindah', 'SRT-2026-0003', 'pengajuan', '2026-11-01 10:43:00'],
                [$agus, 'Mengajukan Surat Keterangan Tidak Mampu', 'SRT-2026-0005', 'pengajuan', '2026-10-31 13:10:00'],
                [$siti, 'Memverifikasi berkas SRT-2026-0006 milik Nur Halimah', 'SRT-2026-0006', 'verifikasi', '2026-10-30 14:00:00'],
                [$kades, 'Menyetujui SRT-2026-0009 milik Nur Halimah', 'SRT-2026-0009', 'approval', '2026-10-27 11:00:00'],
                [$siti, 'Menerbitkan & mengarsipkan SRT-2026-0018 milik Dewi Lestari', 'SRT-2026-0018', 'terbit', '2026-10-07 15:20:00'],
            ];

            foreach ($logs as [$actor, $aksi, $kode, $tipe, $time]) {
                AktivitasLog::create([
                    'user_id' => $actor->id,
                    'aktor' => $actor->name,
                    'peran_aktor' => $actor->role_label,
                    'aksi' => $aksi,
                    'kode_surat' => $kode,
                    'tipe' => $tipe,
                    'created_at' => Carbon::parse($time),
                ]);
            }
        }
    }

    private function generateSampleSignaturePng(): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $img = imagecreatetruecolor(320, 100);
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);

        $ink = imagecolorallocate($img, 10, 130, 90);
        imagesetthickness($img, 3);

        $points = [
            [28, 72], [44, 24], [52, 64], [64, 34], [78, 62],
            [92, 46], [108, 58], [122, 30], [136, 62], [156, 48],
            [176, 56], [198, 38], [220, 58], [248, 44], [284, 54],
        ];
        for ($i = 0; $i < count($points) - 1; $i++) {
            imageline($img, $points[$i][0], $points[$i][1], $points[$i + 1][0], $points[$i + 1][1], $ink);
        }
        imageline($img, 24, 78, 290, 68, $ink);

        ob_start();
        imagepng($img);
        $data = ob_get_clean();
        imagedestroy($img);

        return is_string($data) ? $data : null;
    }
}
