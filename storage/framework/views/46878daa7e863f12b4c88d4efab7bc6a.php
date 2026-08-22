<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            line-height: 1.5;
        }

        /* ── Header ── */
        .header {
            background: #1a6b3a;
            color: #fff;
            padding: 14px 20px;
            display: table;
            width: 100%;
        }
        .header-left  { display: table-cell; vertical-align: middle; width: 60%; }
        .header-right { display: table-cell; vertical-align: middle; text-align: right; font-size: 9px; opacity: .8; }
        .header h1 { font-size: 14px; font-weight: bold; margin-bottom: 2px; }
        .header p  { font-size: 10px; opacity: .85; }

        /* ── Nomor pendaftaran (badge tengah) ── */
        .nomor-box {
            text-align: center;
            background: #f0faf5;
            border: 2px solid #1a6b3a;
            border-radius: 6px;
            padding: 10px;
            margin: 14px 20px;
        }
        .nomor-box .nomor  { font-size: 20px; font-weight: bold; color: #1a6b3a; letter-spacing: 3px; }
        .nomor-box .label  { font-size: 10px; color: #6c757d; margin-top: 2px; }

        /* ── Status badge ── */
        .status-wrap { text-align: center; margin-bottom: 14px; }
        .status-badge {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 10px;
        }
        .s-lulus       { background: #d5f5e3; color: #0a6640; border: 1px solid #a9dfbf; }
        .s-tidak_lulus { background: #fadbd8; color: #a93226; border: 1px solid #f5b7b1; }
        .s-submitted   { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .s-draft       { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        /* ── Section ── */
        .section { margin: 0 20px 12px; }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #fff;
            background: #1a6b3a;
            padding: 5px 10px;
            border-radius: 4px 4px 0 0;
        }
        .section-body {
            border: 1px solid #d0e8da;
            border-top: none;
            border-radius: 0 0 4px 4px;
            overflow: hidden;
        }

        /* ── Tabel info ── */
        table.info { width: 100%; border-collapse: collapse; }
        table.info tr:nth-child(even) { background: #f9fffe; }
        table.info td {
            padding: 6px 10px;
            vertical-align: top;
            border-bottom: 1px solid #eef5f0;
        }
        table.info td:first-child  { width: 36%; color: #555; font-weight: 500; }
        table.info td:nth-child(2) { width: 3%; color: #888; }
        table.info tr:last-child td { border-bottom: none; }

        /* ── Tabel dokumen ── */
        table.dokumen { width: 100%; border-collapse: collapse; }
        table.dokumen th {
            background: #f0faf5;
            padding: 6px 10px;
            text-align: left;
            font-size: 10px;
            border-bottom: 1px solid #d0e8da;
            font-weight: bold;
        }
        table.dokumen td {
            padding: 5px 10px;
            border-bottom: 1px solid #eef5f0;
            font-size: 10px;
        }
        table.dokumen tr:last-child td { border-bottom: none; }

        .dok-diterima  { color: #0a6640; font-weight: 600; }
        .dok-ditolak   { color: #a93226; font-weight: 600; }
        .dok-menunggu  { color: #7c5700; }

        /* ── Footer ── */
        .footer {
            margin: 16px 20px 0;
            padding-top: 12px;
            border-top: 1px dashed #ccc;
            display: table;
            width: calc(100% - 40px);
        }
        .footer-left  { display: table-cell; width: 60%; vertical-align: top; }
        .footer-right { display: table-cell; text-align: center; vertical-align: top; }
        .footer-note  { font-size: 9px; color: #6c757d; line-height: 1.6; }
        .ttd-label    { font-size: 10px; color: #555; margin-bottom: 46px; }
        .ttd-name     {
            font-size: 10px;
            font-weight: bold;
            border-top: 1px solid #333;
            padding-top: 4px;
            display: inline-block;
        }

        /* ── Watermark ── */
        .watermark {
            position: fixed;
            top: 38%; left: 5%;
            font-size: 55px;
            color: rgba(26,107,58,.05);
            transform: rotate(-30deg);
            font-weight: bold;
            white-space: nowrap;
            z-index: -1;
        }

        /* ── Kolom dua ── */
        .two-col { display: table; width: 100%; margin: 0 20px 12px; width: calc(100% - 40px); }
        .col-half { display: table-cell; width: 50%; vertical-align: top; padding-right: 8px; }
        .col-half:last-child { padding-right: 0; padding-left: 8px; }
    </style>
</head>
<body>


<div class="watermark">SD IT NURUL UMMAH TIGO JANGKO</div>


<div class="header">
    <div class="header-left">
        <h1>BUKTI PENDAFTARAN PPDB</h1>
        <p>SD IT NURUL UMMAH TIGO JANGKO &mdash; SDIT &middot; Kota Padang Panjang</p>
    </div>
    <div class="header-right">
        Dicetak: <?php echo e(now()->format('d M Y, H:i')); ?> WIB
    </div>
</div>


<div class="nomor-box">
    <div class="nomor"><?php echo e($pendaftaran->nomor_pendaftaran); ?></div>
    <div class="label">
        Nomor Pendaftaran &mdash; <?php echo e($pendaftaran->jenjang); ?> &mdash; TA <?php echo e($pendaftaran->tahun_ajaran); ?>

    </div>
</div>


<div class="status-wrap">
    <?php
        $statusClass = match($pendaftaran->status) {
            'lulus'       => 's-lulus',
            'tidak_lulus' => 's-tidak_lulus',
            'submitted'   => 's-submitted',
            default       => 's-draft',
        };
        $statusLabel = match($pendaftaran->status) {
            'lulus'       => '🎉 Dinyatakan LULUS',
            'tidak_lulus' => '✗ Tidak Lulus',
            'submitted'   => '⏳ Terkirim — Menunggu Verifikasi',
            'draft'       => 'Draft — Belum Dikirim',
            default       => ucfirst($pendaftaran->status),
        };
    ?>
    <span class="status-badge <?php echo e($statusClass); ?>">Status: <?php echo e($statusLabel); ?></span>
</div>


<div class="section">
    <div class="section-title">DATA CALON SISWA</div>
    <div class="section-body">
        <table class="info">
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><strong><?php echo e($pendaftaran->nama_siswa); ?></strong></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->tanggal_lahir?->translatedFormat('d F Y') ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->tempat_lahir ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->agama ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->asal_sekolah ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->alamat ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Jenjang yang Dipilih</td>
                <td>:</td>
                <td><strong><?php echo e($pendaftaran->jenjang); ?></strong></td>
            </tr>
        </table>
    </div>
</div>


<div class="section">
    <div class="section-title">DATA ORANG TUA / WALI</div>
    <div class="section-body">
        <table class="info">
            <tr>
                <td>Nama Ayah</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->nama_ayah ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->nama_ibu ?? '-'); ?></td>
            </tr>
            <tr>
                <td>No. HP / WhatsApp</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->no_hp_ortu ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Pekerjaan Ayah</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->pekerjaan_ayah ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Pekerjaan Ibu</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->pekerjaan_ibu ?? '-'); ?></td>
            </tr>
        </table>
    </div>
</div>


<?php if($pendaftaran->dokumens && $pendaftaran->dokumens->isNotEmpty()): ?>
<div class="section">
    <div class="section-title">KELENGKAPAN BERKAS</div>
    <div class="section-body">
        <table class="dokumen">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Dokumen</th>
                    <th>Nama File</th>
                    <th>Status Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $pendaftaran->dokumens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $dok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td><?php echo e(ucfirst(str_replace('_', ' ', $dok->jenis_dokumen))); ?></td>
                    <td><?php echo e($dok->nama_file_asli ?? '-'); ?></td>
                    <td>
                        <?php if($dok->status_verifikasi === 'diterima'): ?>
                            <span class="dok-diterima">✓ Diterima</span>
                        <?php elseif($dok->status_verifikasi === 'ditolak'): ?>
                            <span class="dok-ditolak">✗ Ditolak</span>
                        <?php else: ?>
                            <span class="dok-menunggu">⏳ Menunggu</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>


<?php if($pendaftaran->pembayaran): ?>
<div class="section">
    <div class="section-title">INFORMASI PEMBAYARAN</div>
    <div class="section-body">
        <table class="info">
            <tr>
                <td>Jumlah Bayar</td>
                <td>:</td>
                <td>Rp <?php echo e(number_format($pendaftaran->pembayaran->jumlah, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Bank Tujuan</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->pembayaran->bank ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Tanggal Transfer</td>
                <td>:</td>
                <td><?php echo e($pendaftaran->pembayaran->tanggal_bayar?->format('d M Y') ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Status Verifikasi</td>
                <td>:</td>
                <td>
                    <?php if($pendaftaran->pembayaran->status_verifikasi === 'diterima'): ?>
                        <span class="dok-diterima">✓ Diterima</span>
                    <?php elseif($pendaftaran->pembayaran->status_verifikasi === 'ditolak'): ?>
                        <span class="dok-ditolak">✗ Ditolak</span>
                    <?php else: ?>
                        <span class="dok-menunggu">⏳ Menunggu Verifikasi</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
</div>
<?php endif; ?>


<div class="footer">
    <div class="footer-left">
        <div class="footer-note">
            <strong>Catatan:</strong><br>
            &bull; Bukti pendaftaran ini dicetak dari sistem PPDB online SD IT NURUL UMMAH TIGO JANGKO.<br>
            &bull; Simpan dokumen ini sebagai arsip pendaftaran Anda.<br>
            &bull; Untuk informasi lebih lanjut, hubungi panitia PPDB sekolah.<br>
            &bull; Nomor Pendaftaran: <strong><?php echo e($pendaftaran->nomor_pendaftaran); ?></strong>
        </div>
    </div>
    <div class="footer-right">
        <div class="ttd-label">
            Padang Panjang, <?php echo e(now()->translatedFormat('d F Y')); ?>

        </div>
        <div class="ttd-name">
            Panitia PPDB<br>SD IT NURUL UMMAH TIGO JANGKO
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/pdf/bukti_pendaftaran.blade.php ENDPATH**/ ?>