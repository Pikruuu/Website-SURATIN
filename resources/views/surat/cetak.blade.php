<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat {{ $pengajuan->kode }} — SURATIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Times New Roman", Georgia, serif;
            background: #f3f7f4;
            color: #111827;
            margin: 0;
            padding: 24px;
        }
        .toolbar {
            max-width: 780px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: system-ui, sans-serif;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
        }
        .btn-primary {
            background: #009e6a;
            border-color: #009e6a;
            color: #fff;
        }
        .paper {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            padding: 48px 56px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
            position: relative;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #111827;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }
        .kop .l1 { font-size: 15px; font-weight: bold; letter-spacing: .04em; }
        .kop .l2 { font-size: 15px; font-weight: bold; }
        .kop .l3 { font-size: 20px; font-weight: bold; letter-spacing: .06em; margin: 2px 0; }
        .kop .addr { font-size: 11px; color: #374151; }
        .title { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; margin-bottom: 4px; }
        .nomor { text-align: center; font-size: 13px; margin-bottom: 24px; }
        p { font-size: 14px; line-height: 1.7; text-align: justify; margin: 0 0 14px; }
        table.data { width: 100%; margin: 16px 0 20px; border-collapse: collapse; font-size: 14px; }
        table.data td { padding: 4px 6px; vertical-align: top; }
        table.data td:first-child { width: 180px; }
        table.data td:nth-child(2) { width: 14px; }
        .sign-wrap { display: flex; justify-content: flex-end; margin-top: 36px; }
        .sign-box { width: 260px; text-align: center; font-size: 14px; }
        .sign-img { height: 74px; margin: 6px auto; display: flex; align-items: center; justify-content: center; }
        .sign-img img { max-height: 70px; max-width: 220px; }
        .watermark {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-24deg);
            font-size: 72px;
            font-weight: bold;
            letter-spacing: .16em;
            color: rgba(15, 23, 42, 0.06);
            pointer-events: none;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .paper { box-shadow: none; border: none; padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn"><i class="bi bi-arrow-left"></i> Kembali</a>
        <div style="display:flex; gap:8px;">
            @if ($pengajuan->status === \App\Models\PengajuanSurat::STATUS_SELESAI)
                <a href="{{ route('surat.download', $pengajuan) }}" class="btn"><i class="bi bi-download"></i> Unduh TXT</a>
            @endif
            <button type="button" onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
        </div>
    </div>

    <article class="paper">
        @if ($pengajuan->status !== \App\Models\PengajuanSurat::STATUS_SELESAI)
            <div class="watermark">DRAFT</div>
        @endif

        <div class="kop">
            <div class="l1">PEMERINTAH {{ mb_strtoupper($config['kota']) }}</div>
            <div class="l2">{{ mb_strtoupper($config['kecamatan']) }}</div>
            <div class="l3">{{ mb_strtoupper($config['kelurahan']) }}</div>
            <div class="addr">{{ $config['alamat'] }} · Telp. {{ $config['telepon'] }} · Email: {{ $config['email'] }}</div>
        </div>

        <div class="title">{{ $pengajuan->jenisSurat->judul_dokumen }}</div>
        <div class="nomor">Nomor: {{ $pengajuan->nomor_surat ?? '— (Draft Belum Diterbitkan)' }}</div>

        <p>
            Yang bertanda tangan di bawah ini, Kepala {{ $config['kelurahan'] }} {{ $config['kecamatan'] }} {{ $config['kota'] }},
            dengan ini menerangkan bahwa nama tersebut di bawah ini adalah benar warga {{ $config['kelurahan'] }} dan yang bersangkutan
            mengajukan permohonan <strong>{{ $pengajuan->jenisSurat->nama }}</strong>.
        </p>

        <table class="data">
            <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $pengajuan->nama_pemohon }}</strong></td></tr>
            <tr><td>NIK</td><td>:</td><td>{{ $pengajuan->nik_pemohon }}</td></tr>
            <tr><td>Alamat Domisili</td><td>:</td><td>{{ $pengajuan->alamat_pemohon }}</td></tr>
            <tr><td>No. Handphone</td><td>:</td><td>{{ $pengajuan->telepon_pemohon }}</td></tr>
            <tr><td>Jenis Permohonan</td><td>:</td><td>{{ $pengajuan->jenisSurat->nama }}</td></tr>
            <tr><td>Keperluan</td><td>:</td><td>{{ $pengajuan->keperluan }}</td></tr>
            <tr><td>Kode Pengajuan</td><td>:</td><td>{{ $pengajuan->kode }}</td></tr>
        </table>

        <p>Demikian surat ini dibuat dengan sebenarnya, untuk dapat dipergunakan sebagaimana mestinya.</p>

        <div class="sign-wrap">
            <div class="sign-box">
                <div>{{ $config['kota'] }}, {{ ($pengajuan->diterbitkan_pada ?? $pengajuan->disetujui_pada ?? $pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y') }}</div>
                <div style="margin-top:4px;">Kepala {{ $config['kelurahan'] }}</div>
                <div class="sign-img">
                    @if ($pengajuan->signature_path)
                        <img src="{{ route('surat.signature', $pengajuan) }}" alt="Tanda tangan digital Kepala Desa">
                    @else
                        <span style="font-size:11px; color:#9ca3af;">(Menunggu Tanda Tangan Digital)</span>
                    @endif
                </div>
                <div><strong><u>{{ $pengajuan->penyetuju?->name ?? 'H. Ahmad Wijaya' }}</u></strong></div>
            </div>
        </div>
    </article>
</body>
</html>
