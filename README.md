# SURATIN — Sistem Pengajuan dan Pelacakan Surat Kelurahan

![SURATIN](Preview/index.png)

**SURATIN** adalah tugas besar mata kuliah **Pemrograman Website** yang dikembangkan oleh **Kelompok 5**. Aplikasi ini merupakan sistem informasi pelayanan surat kelurahan yang mencakup proses pengajuan surat oleh warga, verifikasi dan persetujuan oleh petugas dan kepala desa, pelacakan status surat, hingga arsip dan laporan untuk kebutuhan administrasi kelurahan.

## Informasi Tugas

| | |
|---|---|
| **Mata Kuliah** | Pemrograman Website |
| **Dosen Pengampu** | Mastuty Ayu Ningtyas, S.Kom., M.MT |
| **Institusi** | Prodi Teknologi Informasi, Fakultas Direktorat Kampus Surabaya, Universitas Telkom Surabaya |
| **Tahun** | 2026 |

### Anggota Kelompok 5

| No. | Nama | NIM |
|---|---|---:|
| 1 | Muhammad Fikri Al Fathoni | 103092400074 |
| 2 | Laura Djasmine Putri Tandiawan | 103092400077 |
| 3 | Hans Harold Barus | 103092400082 |
| 4 | Floren Fransiska | 103092400086 |
| 5 | I Gede Arya Lanang Yudarma | 103092430001 |

## Fitur Utama

Sistem mencakup proses utama pelayanan surat di kelurahan:

1. **Pengajuan Surat** — warga mengisi form dan mengunggah dokumen pendukung untuk membuat surat.
2. **Verifikasi & Persetujuan Surat** — petugas melakukan pengecekan dan menentukan status pengajuan.
3. **Pelacakan Status Surat** — warga dapat memantau perkembangan surat yang diajukan.
4. **Arsip & Laporan Surat** — surat yang sudah selesai tersimpan di arsip dan dapat dibuat laporannya.
5. **Manajemen Pengguna** — manajemen akun untuk admin, petugas, dan warga demi keamanan akses.

## Role Pengguna

| Role | Deskripsi | Halaman |
|---|---|---|
| **Warga** | Mengajukan surat dan memantau statusnya | Dashboard warga, ajukan surat, lacak surat |
| **Petugas Kelurahan** | Memeriksa kelengkapan surat dan menerima persetujuan dari kepala desa | Dashboard petugas, verifikasi surat, arsip surat |
| **Admin Sistem** | Mengelola data pengguna, arsip, dan laporan surat | Dashboard admin, manajemen pengguna, laporan surat |
| **Kepala Desa** | Menyetujui/menolak pengajuan, menandatangani surat, dan melihat dashboard petugas | Approval surat, tinjau approval |

## Halaman & Preview

| Halaman | Preview |
|---|---|
| Landing Page | ![Index](Preview/index.png) |
| Register | ![Register](Preview/register.png) |
| Dashboard Warga | ![Dashboard Warga](Preview/dashboard-warga.png) |
| Ajukan Surat | ![Ajukan Surat](Preview/ajukan-surat.png) |
| Lacak Surat | ![Lacak Surat](Preview/lacak-surat.png) |
| Dashboard Petugas | ![Dashboard Petugas](Preview/dashboard-petugas.png) |
| Verifikasi Antrean | ![Verifikasi Antrean](Preview/verifikasi-antrean.png) |
| Verifikasi Detail | ![Verifikasi Detail](Preview/verifikasi-detail.png) |
| Verifikasi Detail Disetujui | ![Verifikasi Detail Disetujui](Preview/verifikasi-detail-disetujui.png) |
| Approval Surat (Kepala Desa) | ![Approval Surat](Preview/approval-surat.png) |
| Tinjau Approval | ![Tinjau Approval](Preview/tinjau-approval.png) |
| Arsip Surat | ![Arsip Surat](Preview/arsip-surat.png) |
| Dashboard Admin | ![Dashboard Admin](Preview/dashboard-admin.png) |
| Manajemen Pengguna | ![Manajemen Pengguna](Preview/manajemen-pengguna.png) |
| Laporan Surat | ![Laporan Surat](Preview/laporan-surat.png) |

## Struktur Proyek

```
suratin/
├── index.html              # Landing page
├── pages/                  # Halaman-halaman aplikasi
│   ├── register.html
│   ├── dashboard-warga.html
│   ├── ajukan-surat.html
│   ├── lacak-surat.html
│   ├── dashboard-petugas.html
│   ├── verifikasi-antrean.html
│   ├── verifikasi-detail.html
│   ├── verifikasi-detail-disetujui.html
│   ├── approval-surat.html
│   ├── tinjau-approval.html
│   ├── arsip-surat.html
│   ├── dashboard-admin.html
│   ├── manajemen-pengguna.html
│   └── laporan-surat.html
├── components/             # Komponen yang dipakai bersama (sidebar)
├── assets/
│   ├── css/                # Stylesheet per halaman + global
│   └── js/                 # Logika frontend per halaman
└── Preview/                # Screenshot halaman
```

## Teknologi

- **HTML5** — struktur halaman
- **CSS3** — styling (custom, per halaman + stylesheet global)
- **JavaScript (Vanilla)** — interaktivitas, filter/sort, dan penyimpanan data lokal (localStorage) untuk mode demo
- **Bootstrap 5.3 & Bootstrap Icons** — via CDN
- **Google Fonts** — Plus Jakarta Sans, Inter, JetBrains Mono

## Cara Menjalankan

Cukup buka `index.html` di browser, atau jalankan server lokal sederhana:

```bash
python -m http.server 8000
# atau
npx serve .
```

Lalu akses `http://localhost:8000`.

> Aplikasi berjalan dalam **mode demo** — data tersimpan lokal di perangkat (localStorage).

## Pembagian Tugas

| Bagian Tugas | Penanggung Jawab |
|---|---|
| Login dan Registrasi serta Dashboard Warga | I Gede Arya Lanang |
| Form Pengajuan Surat & Pelacakan Status Surat | Floren Fransiska |
| Dashboard Petugas & Halaman Verifikasi Surat | M. Fikri Al Fathoni |
| Halaman Arsip Surat & Dashboard Admin | Hans Harold Barus |
| Manajemen Pengguna & Laporan Surat | Laura Djasmine Putri Tandiawan |
| UI untuk Kepala Desa | Dikerjakan bersama |

## Tambahan dari Masukan Dosen

- Menambahkan role **kepala desa** untuk verifikasi dan approve pengajuan.
- Petugas menerima surat persetujuan dari kepala desa.
- Arsip mendukung aksi **preview**, serta penghapusan surat yang sudah melewati masa retensi (10 tahun).
- Kepala desa memiliki akses untuk melihat dashboard petugas.
"# Website-SURATIN--Sistem-Urusan-Administrasi-Terintegrasi-" 
"# Website-SURATIN" 
