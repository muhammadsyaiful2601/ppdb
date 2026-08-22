@extends('layouts.app')
@section('title', 'Pendaftaran Saya')

@push('styles')
    <style>
        /* ── Kartu pendaftaran utama ── */
        .pdft-card {
            background: #fff;
            border: 0.5px solid #e0e8f0;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
        }

        /* ── Header kartu ── */
        .pdft-header {
            background: linear-gradient(135deg, #1a6b3a, #148f77);
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pdft-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pdft-jenjang-badge {
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-size: .78rem;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 20px;
        }

        .pdft-nama {
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
        }

        .pdft-nomor {
            color: rgba(255, 255, 255, .7);
            font-size: .75rem;
        }

        .pdft-status-badge {
            font-size: .72rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* ── Stepper linear ── */
        .stepper-wrap {
            padding: 24px 20px 0;
        }

        .stepper {
            display: flex;
            align-items: flex-start;
            gap: 0;
            position: relative;
        }

        .step-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        /* Garis penghubung antar step */
        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 18px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e0e8f0;
            z-index: 0;
        }

        .step-item.done:not(:last-child)::after {
            background: #1a6b3a;
        }

        .step-item.active:not(:last-child)::after {
            background: #e0e8f0;
        }

        /* Lingkaran step */
        .step-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .82rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
            flex-shrink: 0;
            transition: all .3s;
        }

        .step-circle.done {
            background: #1a6b3a;
            color: #fff;
        }

        .step-circle.active {
            background: #fff;
            color: #1a6b3a;
            border: 2px solid #1a6b3a;
        }

        .step-circle.locked {
            background: #f0f4f8;
            color: #adb5bd;
            border: 2px solid #e0e8f0;
        }

        .step-circle.waiting {
            background: #fff8e1;
            color: #e67e22;
            border: 2px solid #f39c12;
        }

        /* Label step */
        .step-label {
            text-align: center;
            margin-top: 8px;
            font-size: .72rem;
            font-weight: 600;
            color: #6c757d;
            line-height: 1.3;
            max-width: 70px;
        }

        .step-label.done {
            color: #1a6b3a;
        }

        .step-label.active {
            color: #1a6b3a;
        }

        .step-label.waiting {
            color: #e67e22;
        }

        /* Status kecil di bawah label */
        .step-status {
            font-size: .67rem;
            font-weight: 400;
            color: #9ca3af;
            text-align: center;
            margin-top: 2px;
            max-width: 70px;
        }

        .step-status.done {
            color: #1a6b3a;
        }

        .step-status.waiting {
            color: #e67e22;
        }

        /* ── Area aksi (tombol) ── */
        .pdft-action {
            padding: 16px 20px 20px;
        }

        /* Tombol aksi utama */
        .btn-step-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .2s;
            margin-bottom: 8px;
        }

        .btn-aksi-hijau {
            background: #1a6b3a;
            color: #fff;
        }

        .btn-aksi-hijau:hover {
            background: #145230;
            color: #fff;
        }

        .btn-aksi-kuning {
            background: #fff8e1;
            color: #7c5700;
            border: 1.5px solid #f39c12;
        }

        .btn-aksi-kuning:hover {
            background: #fef3c7;
            color: #7c5700;
        }

        .btn-aksi-outline {
            background: #fff;
            color: #1a6b3a;
            border: 1.5px solid #1a6b3a;
        }

        .btn-aksi-outline:hover {
            background: #f0faf5;
            color: #1a6b3a;
        }

        .btn-aksi-abu {
            background: #f8fafc;
            color: #9ca3af;
            border: 1.5px solid #e0e8f0;
            cursor: default;
        }

        /* ── Info box: instruksi langkah aktif ── */
        .step-info-box {
            background: #f0faf5;
            border: 1px solid #a8d5be;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 12px;
            font-size: .83rem;
            color: #1a5276;
        }

        .step-info-box.warning {
            background: #fff8e1;
            border-color: #f39c12;
            color: #7c5700;
        }

        .step-info-box.locked-box {
            background: #f8fafc;
            border-color: #e0e8f0;
            color: #9ca3af;
        }

        /* ── Info data siswa ── */
        .pdft-info {
            display: flex;
            gap: 32px;
            padding: 0 20px 16px;
            flex-wrap: wrap;
        }

        .pdft-info-item {
            font-size: .82rem;
        }

        .pdft-info-label {
            color: #9ca3af;
            margin-bottom: 2px;
        }

        .pdft-info-value {
            font-weight: 500;
            color: #2d3748;
        }

        .preview-section {
            background: #fff;
            border: 0.5px solid #e0e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .preview-head {
            background: #f8fafc;
            border-bottom: 1px solid #e0e8f0;
            padding: 12px 18px;
            font-size: .88rem;
            font-weight: 600;
            color: #1a6b3a;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .preview-body {
            padding: 16px 18px;
        }

        .preview-row {
            display: flex;
            padding: 7px 0;
            border-bottom: 1px solid #f0f4f8;
            font-size: .85rem;
        }

        .preview-row:last-child {
            border-bottom: none;
        }

        .preview-label {
            width: 42%;
            color: #6c757d;
            flex-shrink: 0;
        }

        .preview-value {
            flex: 1;
            font-weight: 500;
            color: #1a1a2e;
        }

        .dokumen-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f4f8;
            font-size: .85rem;
        }

        .dokumen-item:last-child {
            border-bottom: none;
        }
    </style>
@endpush

@section('content')

    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2" style="color:#1a6b3a"></i>
                Pendaftaran Saya
            </h5>
            <small class="text-muted">Ikuti setiap langkah secara berurutan</small>
        </div>
        @if ($pendaftarans->isEmpty() || $pendaftarans->count() < 3)
            <a href="{{ route('user.pendaftaran.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pendaftaran
            </a>
        @endif
    </div>

    {{-- Alert flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 mb-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2 mb-3">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($pendaftarans as $pdft)
        @php
            // ── Hitung status setiap langkah ──
            $s1_done = in_array($pdft->status, ['submitted', 'lulus', 'tidak_lulus']) || $pdft->status !== 'draft';
            $s2_done = $pdft->pembayaran?->status_verifikasi === 'diterima';
            $s2_wait = $pdft->pembayaran && $pdft->pembayaran->status_verifikasi === 'menunggu';
            $s2_tolak = $pdft->pembayaran?->status_verifikasi === 'ditolak';
            $s2_unlock = $s1_done; // bayar bisa diakses jika formulir submitted
            $s5_done = in_array($pdft->status, ['lulus', 'tidak_lulus']);
            $s5_lulus = $pdft->status === 'lulus';

            // Status badge header
            $headerBadge = match ($pdft->status) {
                'draft' => ['label' => 'Draft', 'bg' => 'rgba(255,255,255,.15)', 'color' => '#fff'],
                'submitted' => ['label' => 'Terkirim', 'bg' => '#fff3cd', 'color' => '#7c5700'],
                'lulus' => ['label' => '🎉 Lulus', 'bg' => '#d5f5e3', 'color' => '#0a6640'],
                'tidak_lulus' => ['label' => 'Tidak Lulus', 'bg' => '#fadbd8', 'color' => '#a93226'],
                default => ['label' => ucfirst($pdft->status), 'bg' => 'rgba(255,255,255,.15)', 'color' => '#fff'],
            };

            // Tentukan langkah aktif saat ini
            if (!$s1_done) {
                $langkahAktif = 1;
            } elseif (!$s2_done) {
                $langkahAktif = 2;
            } elseif (!$s5_done) {
                $langkahAktif = 3;
            } else {
                $langkahAktif = 4;
            } // semua selesai
        @endphp

        <div class="pdft-card">

            {{-- ── Header kartu ── --}}
            <div class="pdft-header">
                <div class="pdft-header-left">
                    <span class="pdft-jenjang-badge">{{ $pdft->jenjang }}</span>
                    <div>
                        <div class="pdft-nama">{{ $pdft->nama_siswa }}</div>
                        <div class="pdft-nomor">#{{ $pdft->nomor_pendaftaran }}</div>
                    </div>
                </div>
                <span class="pdft-status-badge"
                    style="background:{{ $headerBadge['bg'] }};color:{{ $headerBadge['color'] }}">
                    {{ $headerBadge['label'] }}
                </span>
            </div>

            {{-- ── Info singkat siswa ── --}}
            <div class="pdft-info mt-3">
                <div class="pdft-info-item">
                    <div class="pdft-info-label">Jenis Kelamin</div>
                    <div class="pdft-info-value">
                        {{ $pdft->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </div>
                </div>
                <div class="pdft-info-item">
                    <div class="pdft-info-label">Tanggal Lahir</div>
                    <div class="pdft-info-value">{{ $pdft->tanggal_lahir?->format('d M Y') }}</div>
                </div>
                <div class="pdft-info-item">
                    <div class="pdft-info-label">Orang Tua</div>
                    <div class="pdft-info-value">{{ $pdft->user->name }}</div>
                </div>
                <div class="pdft-info-item">
                    <div class="pdft-info-label">No. HP</div>
                    <div class="pdft-info-value">{{ $pdft->no_hp_ortu }}</div>
                </div>
            </div>

            {{-- ── Stepper ── --}}
            <div class="stepper-wrap">
                <div class="stepper">

                    {{-- Step 1: Formulir --}}
                    @php
                        $c1 = $s1_done ? 'done' : 'active';
                    @endphp
                    <div class="step-item {{ $c1 }}">
                        <div class="step-circle {{ $c1 }}">
                            @if ($s1_done)
                                <i class="bi bi-check-lg"></i>
                            @else
                                1
                            @endif
                        </div>
                        <div class="step-label {{ $c1 }}">Formulir<br>& Berkas</div>
                        <div class="step-status {{ $c1 }}">
                            {{ $s1_done ? 'Terkirim ✓' : 'Belum dikirim' }}
                        </div>
                    </div>

                    {{-- Step 2: Pembayaran --}}
                    @php
                        $c2 = $s2_done ? 'done' : ($s2_wait ? 'waiting' : ($s2_unlock ? 'active' : 'locked'));
                    @endphp
                    <div class="step-item {{ $c2 }}">
                        <div class="step-circle {{ $c2 }}">
                            @if ($s2_done)
                                <i class="bi bi-check-lg"></i>
                            @elseif($s2_wait)
                                <i class="bi bi-hourglass-split" style="font-size:.75rem"></i>
                            @else
                                2
                            @endif
                        </div>
                        <div class="step-label {{ $c2 }}">Pembayaran</div>
                        <div class="step-status {{ $s2_done ? 'done' : ($s2_wait ? 'waiting' : '') }}">
                            @if ($s2_done)
                                Diterima ✓
                            @elseif($s2_wait)
                                Menunggu...
                            @elseif($s2_tolak)
                                Ditolak ✗
                            @elseif($s2_unlock)
                                Belum upload
                            @else
                                Terkunci
                            @endif
                        </div>
                    </div>

                    {{-- Step 3: Hasil --}}
                    @php
                        $c5 = $s5_done ? 'done' : 'locked';
                    @endphp
                    <div class="step-item {{ $c5 }}">
                        <div class="step-circle {{ $c5 }}">
                            @if ($s5_lulus)
                                🎉
                            @elseif($s5_done)
                                <i class="bi bi-check-lg"></i>
                            @else
                                5
                            @endif
                        </div>
                        <div class="step-label {{ $c5 }}">Hasil<br>Seleksi</div>
                        <div class="step-status {{ $s5_done ? 'done' : '' }}">
                            @if ($s5_lulus)
                                Lulus 🎉
                            @elseif($s5_done)
                                Tidak Lulus
                            @else
                                Menunggu
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- ── Area Aksi: tampilkan hanya langkah yang sedang aktif ── --}}
            <div class="pdft-action">

                {{-- LANGKAH 1: Formulir belum dikirim --}}
                @if ($langkahAktif === 1)
                    <div class="step-info-box">
                        <i class="bi bi-arrow-right-circle me-1"></i>
                        <strong>Langkah 1:</strong> Isi formulir pendaftaran dan upload semua berkas yang diperlukan,
                        lalu klik <strong>Kirim Pendaftaran</strong>.
                    </div>
                    <a href="{{ route('user.pendaftaran.edit', $pdft) }}" class="btn-step-primary btn-aksi-hijau">
                        <i class="bi bi-pencil-square"></i> Isi / Edit Formulir & Berkas
                    </a>
                    @if ($pdft->status === 'draft')
                        <form id="draftSubmitForm-{{ $pdft->id }}" action="{{ route('user.pendaftaran.submit', $pdft) }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        <button type="button" class="btn-step-primary btn-aksi-outline mt-2"
                            data-bs-toggle="modal" data-bs-target="#previewModal-{{ $pdft->id }}">
                            <i class="bi bi-send"></i> Kirim Pendaftaran
                        </button>

                        <!-- Preview Modal -->
                        <div class="modal fade" id="previewModal-{{ $pdft->id }}" tabindex="-1"
                            aria-labelledby="previewModalLabel-{{ $pdft->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content" style="border-radius:14px;overflow:hidden">
                                    <div class="modal-header border-bottom-0">
                                        <div>
                                            <h5 class="modal-title" id="previewModalLabel-{{ $pdft->id }}">
                                                Preview Pendaftaran
                                            </h5>
                                            <small class="text-muted">Periksa kembali data sebelum mengirim pendaftaran.</small>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="preview-section">
                                            <div class="preview-head">
                                                <i class="bi bi-person-fill"></i> Data Calon Siswa
                                            </div>
                                            <div class="preview-body">
                                                <div class="preview-row">
                                                    <span class="preview-label">Nama Lengkap</span>
                                                    <span class="preview-value">{{ $pdft->nama_siswa }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Jenis Kelamin</span>
                                                    <span class="preview-value">{{ $pdft->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Tanggal Lahir</span>
                                                    <span class="preview-value">{{ $pdft->tanggal_lahir?->format('d F Y') }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Tempat Lahir</span>
                                                    <span class="preview-value">{{ $pdft->tempat_lahir ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Asal Sekolah</span>
                                                    <span class="preview-value">{{ $pdft->asal_sekolah ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Alamat</span>
                                                    <span class="preview-value">{{ $pdft->alamat ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="preview-section">
                                            <div class="preview-head">
                                                <i class="bi bi-people-fill"></i> Data Orang Tua / Wali
                                            </div>
                                            <div class="preview-body">
                                                <div class="preview-row">
                                                    <span class="preview-label">Nama Ayah</span>
                                                    <span class="preview-value">{{ $pdft->nama_ayah ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Nama Ibu</span>
                                                    <span class="preview-value">{{ $pdft->nama_ibu ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Pekerjaan Ayah</span>
                                                    <span class="preview-value">{{ $pdft->pekerjaan_ayah ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">Pekerjaan Ibu</span>
                                                    <span class="preview-value">{{ $pdft->pekerjaan_ibu ?? '-' }}</span>
                                                </div>
                                                <div class="preview-row">
                                                    <span class="preview-label">No. HP / WA</span>
                                                    <span class="preview-value">{{ $pdft->no_hp_ortu }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="preview-section">
                                            <div class="preview-head">
                                                <i class="bi bi-folder-fill"></i> Berkas yang Diupload
                                            </div>
                                            <div class="preview-body">
                                                @forelse($pdft->dokumens as $dok)
                                                    <div class="dokumen-item">
                                                        <i class="bi bi-file-earmark-check"
                                                            style="color:#1a6b3a;font-size:1.1rem;flex-shrink:0"></i>
                                                        <div>
                                                            <div style="font-weight:500">
                                                                {{ ucfirst(str_replace('_', ' ', $dok->jenis_dokumen)) }}
                                                            </div>
                                                            <div style="font-size:.75rem;color:#6c757d">
                                                                {{ $dok->nama_file_asli }}
                                                            </div>
                                                        </div>
                                                        <span class="badge ms-auto"
                                                            style="background:#e8f5ee;color:#1a6b3a;font-size:.7rem">
                                                            Terupload
                                                        </span>
                                                    </div>
                                                @empty
                                                    <div class="text-center py-3 text-muted" style="font-size:.85rem">
                                                        <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                                                        Belum ada berkas yang diupload.
                                                        <a href="{{ route('user.pendaftaran.edit', $pdft) }}">Upload sekarang</a>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0">
                                        <button type="button" class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">Periksa Lagi</button>
                                        <button type="button" class="btn btn-success"
                                            onclick="document.getElementById('draftSubmitForm-{{ $pdft->id }}').submit()">
                                            <i class="bi bi-send me-1"></i> Kirim Pendaftaran
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- LANGKAH 2: Pembayaran --}}
                @elseif($langkahAktif === 2)
                    @if ($s2_tolak)
                        {{-- Bayar ditolak → upload ulang --}}
                        <div class="step-info-box warning">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <strong>Bukti pembayaran ditolak.</strong>
                            Alasan: {{ $pdft->pembayaran->keterangan ?? '-' }}.
                            Silakan upload ulang bukti yang benar.
                        </div>
                    @elseif($s2_wait)
                        {{-- Bayar menunggu verifikasi --}}
                        <div class="step-info-box warning">
                            <i class="bi bi-hourglass-split me-1"></i>
                            <strong>Langkah 2:</strong> Bukti pembayaran sudah diterima.
                            Mohon tunggu admin memverifikasi (1–2 hari kerja).
                        </div>
                    @else
                        {{-- Belum upload bukti bayar --}}
                        <div class="step-info-box">
                            <i class="bi bi-arrow-right-circle me-1"></i>
                            <strong>Langkah 2:</strong> Lakukan pembayaran biaya pendaftaran,
                            lalu upload bukti transfer di halaman pembayaran.
                        </div>
                    @endif

                    <a href="{{ route('user.pembayaran.show', $pdft) }}"
                        class="btn-step-primary {{ $s2_wait ? 'btn-aksi-kuning' : 'btn-aksi-hijau' }}">
                        <i class="bi bi-credit-card"></i>
                        {{ $s2_wait ? 'Lihat Status Pembayaran' : ($s2_tolak ? 'Upload Ulang Bukti Bayar' : 'Upload Bukti Pembayaran') }}
                    </a>

                    @php
                        // Ambil link WA umum dari pengaturan global
                        $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');

                        // Link WA jenjang (untuk yang lulus)
                        $linkWaJenjang =
                            $pdft->daftarUlang?->link_grup_wa ??
                            \App\Models\PengaturanSpmb::aktif()
                                ->where('jenjang', $pdft->jenjang)
                                ->value('link_grup_wa');
                    @endphp

                    {{-- Tombol WA Umum: muncul setelah pembayaran diterima --}}
                    @if ($s2_done && $linkWaUmum)
                        <a href="{{ $linkWaUmum }}" target="_blank" class="btn-main"
                            style="background:#25D366;color:#fff;margin-bottom:8px">
                            <i class="bi bi-whatsapp"></i>
                            Gabung Grup WA Informasi PPDB
                            <small style="opacity:.8;font-size:.72rem">(Semua Jenjang)</small>
                        </a>
                    @endif

                    {{-- Tombol WA Jenjang: hanya muncul setelah lulus --}}
                    @if ($s5_lulus && $linkWaJenjang)
                        <a href="{{ $linkWaJenjang }}" target="_blank" class="btn-main"
                            style="background:#128C7E;color:#fff;margin-bottom:8px">
                            <i class="bi bi-whatsapp"></i>
                            Gabung Grup WA {{ $pdft->jenjang }}
                            <small style="opacity:.8;font-size:.72rem">(Khusus Peserta Lulus)</small>
                        </a>
                    @endif
                    {{-- LANGKAH 3: Menunggu hasil --}}
                @elseif($langkahAktif === 3)
                    <div class="step-info-box warning">
                        <i class="bi bi-hourglass-split me-1"></i>
                        <strong>Semua tahap selesai!</strong>
                        Mohon tunggu pengumuman hasil seleksi dari panitia PPDB.
                        Anda akan menerima notifikasi saat hasil sudah diumumkan.
                    </div>
                    <a href="{{ route('user.pendaftaran.status', $pdft) }}" class="btn-step-primary btn-aksi-outline">
                        <i class="bi bi-info-circle"></i> Lihat Detail Status
                    </a>

                    {{-- SEMUA SELESAI --}}
                @else
                    @if ($s5_lulus)
                        <div class="step-info-box" style="background:#d5f5e3;border-color:#1a6b3a;color:#0a6640">
                            <i class="bi bi-emoji-smile me-1"></i>
                            <strong>🎉 Selamat!</strong> {{ $pdft->nama_siswa }} dinyatakan
                            <strong>LULUS</strong> seleksi PPDB.
                            Segera lakukan konfirmasi daftar ulang.
                        </div>
                        <a href="{{ route('user.daftar_ulang.show', $pdft) }}" class="btn-step-primary btn-aksi-hijau">
                            <i class="bi bi-star"></i> Konfirmasi Daftar Ulang
                        </a>
                    @else
                        <div class="step-info-box" style="background:#fadbd8;border-color:#e74c3c;color:#a93226">
                            <i class="bi bi-info-circle me-1"></i>
                            {{ $pdft->nama_siswa }} dinyatakan <strong>tidak lulus</strong> seleksi PPDB.
                            Terima kasih sudah mendaftar.
                        </div>
                    @endif
                    <a href="{{ route('user.pendaftaran.status', $pdft) }}"
                        class="btn-step-primary btn-aksi-outline mt-2">
                        <i class="bi bi-info-circle"></i> Lihat Detail
                    </a>
                @endif

                {{-- Tombol lihat dokumen (selalu tampil jika sudah submit) --}}
                @if ($s1_done)
                    <a href="{{ route('user.pendaftaran.edit', $pdft) }}" class="btn-step-primary btn-aksi-abu mt-2"
                        style="font-size:.82rem;padding:8px">
                        <i class="bi bi-folder2-open"></i> Lihat Formulir & Dokumen
                    </a>
                @endif

            </div>
        </div>

    @empty
        {{-- Belum ada pendaftaran --}}
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-plus" style="font-size:3rem;color:#c8d8e8;display:block;margin-bottom:16px"></i>
            <h5 style="color:#6c757d;font-weight:500">Belum Ada Pendaftaran</h5>
            <p style="color:#9ca3af;font-size:.9rem">
                Klik tombol di bawah untuk memulai pendaftaran PPDB.
            </p>
            <a href="{{ route('user.pendaftaran.create') }}" class="btn btn-success mt-2">
                <i class="bi bi-plus-circle me-1"></i> Mulai Pendaftaran
            </a>
        </div>
    @endforelse

@endsection
