<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1a1a1a; }

        .kop { text-align: center; border-bottom: 3px solid #1a5276; padding-bottom: 12px; margin-bottom: 16px; }
        .kop h2 { font-size: 16px; color: #1a5276; margin-bottom: 2px; }
        .kop h3 { font-size: 13px; margin-bottom: 2px; }
        .kop p  { font-size: 11px; color: #555; }

        .judul-surat { text-align: center; margin: 16px 0; }
        .judul-surat h3 { font-size: 14px; font-weight: bold; text-decoration: underline; }
        .judul-surat .nomor { font-size: 11px; color: #555; margin-top: 4px; }

        .badge-jenjang {
            display: inline-block;
            background: #1a5276;
            color: #fff;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data td { padding: 5px 8px; font-size: 11px; vertical-align: top; }
        table.data td:first-child { width: 38%; color: #555; }
        table.data td:nth-child(2) { width: 4%; }
        table.data tr:nth-child(even) td { background: #f8f9fa; }

        .section-header {
            background: #1a5276;
            color: #fff;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: bold;
            margin: 12px 0 6px;
            border-radius: 4px;
        }

        .status-box {
            border: 2px solid #1a5276;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            margin: 16px 0;
        }
        .status-box .nomor-pdft {
            font-size: 18px;
            font-weight: bold;
            color: #1a5276;
            letter-spacing: 2px;
        }
        .status-box .label { font-size: 10px; color: #777; margin-bottom: 4px; }

        .status-badge {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 8px;
        }

        .catatan-box {
            background: #fff8e1;
            border: 1px solid #ffe082;
            border-radius: 6px;
            padding: 10px;
            font-size: 10px;
            color: #5d4037;
            margin-top: 12px;
        }

        .footer-pdf {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #ddd;
            padding: 6px 0;
            text-align: center;
            font-size: 10px;
            color: #888;
        }

        .ttd-row { display: flex; justify-content: space-between; margin-top: 32px; }
        .ttd-box { text-align: center; width: 45%; }
        .ttd-box .ttd-line { border-top: 1px solid #333; margin-top: 48px; padding-top: 4px; font-size: 11px; }
    </style>
</head>
<body>

{{-- KOP SURAT --}}
<div class="kop">
    <h2>SD IT NURUL UMMAH TIGO JANGKO</h2>
    <h3>SD IT NURUL UMMAH TIGO JANGKO</h3>
    <p>Jl. Contoh No. 1, Kota Anda | Telp: (021) 1234-5678 | PPDB@sditnurulummahtigojangko.sch.id</p>
</div>

{{-- JUDUL --}}
<div class="judul-surat">
    <h3>BUKTI PENDAFTARAN PPDB</h3>
    <div class="nomor">Tahun Ajaran {{ $pendaftaran->tahun_ajaran ?? date('Y').'/'.(date('Y')+1) }}</div>
</div>

{{-- NOMOR & STATUS --}}
<div class="status-box">
    <div class="label">Nomor Pendaftaran</div>
    <div class="nomor-pdft">{{ $pendaftaran->nomor_pendaftaran }}</div>
    <div style="margin-top:6px">
        <span class="badge-jenjang">{{ $pendaftaran->jenjang }}</span>
    </div>
    @php
        $statusLabel = [
            'draft'        => 'Draft',
            'submitted'    => 'Terkirim',
            'review'       => 'Sedang Diverifikasi',
            'lulus'        => 'LULUS',
            'tidak_lulus'  => 'Tidak Lulus',
        ][$pendaftaran->status] ?? '-';

        $statusColor = [
            'lulus'       => 'background:#d5f5e3;color:#148f77',
            'tidak_lulus' => 'background:#fadbd8;color:#c0392b',
            'submitted'   => 'background:#d6eaf8;color:#1a5276',
            'review'      => 'background:#fef9e7;color:#e67e22',
            default       => 'background:#f0f0f0;color:#666',
        ][$pendaftaran->status] ?? 'background:#f0f0f0;color:#666';
    @endphp
    <span class="status-badge" style="{{ $statusColor }}">{{ $statusLabel }}</span>
</div>

{{-- DATA CALON SISWA --}}
<div class="section-header">DATA CALON SISWA</div>
<table class="data">
    <tr><td>Nama Lengkap</td><td>:</td><td><strong>{{ $pendaftaran->nama_siswa }}</strong></td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir->format('d F Y') }}</td></tr>
    <tr><td>Umur</td><td>:</td><td>{{ $pendaftaran->umurSiswa() }} tahun</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{ $pendaftaran->agama }}</td></tr>
    <tr><td>Asal Sekolah</td><td>:</td><td>{{ $pendaftaran->asal_sekolah ?? '-' }}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{ $pendaftaran->alamat }}</td></tr>
</table>

{{-- DATA ORANG TUA --}}
<div class="section-header">DATA ORANG TUA / WALI</div>
<table class="data">
    <tr><td>Nama Ayah</td><td>:</td><td>{{ $pendaftaran->nama_ayah }}</td></tr>
    <tr><td>Nama Ibu</td><td>:</td><td>{{ $pendaftaran->nama_ibu }}</td></tr>
    <tr><td>No. HP / WhatsApp</td><td>:</td><td>{{ $pendaftaran->no_hp_ortu }}</td></tr>
    <tr><td>Pekerjaan Ayah</td><td>:</td><td>{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</td></tr>
    <tr><td>Pekerjaan Ibu</td><td>:</td><td>{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</td></tr>
</table>

{{-- INFO BIAYA --}}
@if($pengaturan)
<div class="section-header">INFORMASI BIAYA</div>
<table class="data">
    <tr><td>Biaya Pendaftaran</td><td>:</td><td><strong>Rp {{ number_format($pengaturan->biaya_pendaftaran, 0, ',', '.') }}</strong></td></tr>
    <tr><td>Status Pembayaran</td><td>:</td>
        <td>{{ $pendaftaran->pembayaran ? ucfirst($pendaftaran->pembayaran->status_verifikasi) : 'Belum Upload' }}</td>
    </tr>
</table>
@endif

{{-- CATATAN --}}
<div class="catatan-box">
    <strong>Catatan Penting:</strong><br>
    1. Simpan bukti pendaftaran ini dan tunjukkan saat hadir tes/wawancara.<br>
    2. Pantau status pendaftaran secara berkala melalui dashboard sistem PPDB.<br>
    3. Hubungi panitia jika ada pertanyaan: (021) 1234-5678 / ppdb@sditnurulummahtigojangko.sch.id
</div>

{{-- TANDA TANGAN --}}
<div class="ttd-row">
    <div class="ttd-box">
        <div>Pendaftar,</div>
        <div class="ttd-line">{{ $pendaftaran->nama_ayah }} / {{ $pendaftaran->nama_ibu }}</div>
    </div>
    <div class="ttd-box">
        <div>Dicetak pada {{ now()->format('d F Y, H:i') }}</div>
        <div class="ttd-line">Panitia PPDB SD IT NURUL UMMAH TIGO JANGKO</div>
    </div>
</div>

{{-- FOOTER --}}
<div class="footer-pdf">
      Dokumen ini dicetak secara otomatis dari Sistem PPDB SD IT NURUL UMMAH TIGO JANGKO
    | {{ now()->format('d/m/Y H:i:s') }}
</div>

</body>
</html>

{{-- Catatan: Template ini dirancang untuk menghasilkan PDF bukti pendaftaran yang rapi dan informatif. --}}
{{-- Pastikan untuk menginstal font DejaVu Sans di server agar karakter Indonesia tampil dengan baik. --}}
{{-- Gunakan library seperti barryvdh/laravel-dompdf untuk mengonversi Blade ini menjadi PDF. --}}
