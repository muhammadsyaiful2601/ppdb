@extends('layouts.app')
@section('title', 'Bukti Pembayaran')

@section('content')

    <div class="card shadow-sm">
        {{-- Header disamakan dengan Gambar 1 --}}
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2"></i>Bukti Pembayaran</h5>
                {{-- Info Jenjang & Nama diletakkan di bawah judul seperti Gambar 1 --}}
                <small class="text-muted">
                    {{ $pendaftaran->nama_siswa }} — {{ $pendaftaran->jenjang }} #{{ $pendaftaran->nomor_pendaftaran }}
                </small>
            </div>
            {{-- Tombol Kembali di pojok kanan atas --}}
            <a href="{{ route('user.pendaftaran.index') }}" class="btn btn-sm btn-light shadow-sm fw-bold border text-dark">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            {{-- Info Biaya --}}
            @if ($pengaturan)
                <div class="alert alert-info d-flex align-items-center border-0 shadow-sm">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>
                        Biaya pendaftaran yang harus dibayar: <strong>Rp
                            {{ number_format($pengaturan->biaya_pendaftaran, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @endif

            {{-- Status Verifikasi --}}
            @if ($pendaftaran->pembayaran)
                <div
                    class="alert {{ $pendaftaran->pembayaran->status_verifikasi === 'diterima' ? 'alert-success' : ($pendaftaran->pembayaran->status_verifikasi === 'ditolak' ? 'alert-danger' : 'alert-warning') }} border-0 shadow-sm">
                    @if ($pendaftaran->pembayaran->status_verifikasi === 'diterima')
                        <i class="bi bi-check-circle-fill me-2"></i> Pembayaran Anda telah <strong>diterima</strong> oleh
                        admin.
                    @elseif($pendaftaran->pembayaran->status_verifikasi === 'ditolak')
                        <i class="bi bi-x-circle-fill me-2"></i> Pembayaran <strong>ditolak</strong>. Alasan:
                        {{ $pendaftaran->pembayaran->keterangan }}
                        <br><small class="ms-4">Silakan upload ulang bukti pembayaran yang benar.</small>
                    @else
                        <i class="bi bi-clock-history me-2"></i> Bukti pembayaran sedang <strong>menunggu
                            verifikasi</strong> admin. Mohon tunggu.
                    @endif
                </div>

                {{-- Preview bukti yang sudah ada --}}
                <div class="mb-4 p-3 border rounded bg-light">
                    <label class="fw-bold mb-2">Bukti Saat Ini:</label><br>
                    <a href="{{ $pendaftaran->pembayaran->urlBukti() }}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye me-1"></i> Lihat File Bukti
                    </a>
                </div>
            @endif

            {{-- Form Upload (Hanya muncul jika belum bayar atau ditolak) --}}
            @if (!$pendaftaran->pembayaran || $pendaftaran->pembayaran->status_verifikasi !== 'diterima')
                <form action="{{ route('user.pembayaran.store', $pendaftaran) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mt-2">

                        <div class="mb-4 bg-light p-3 rounded border shadow-sm">
                            <label class="form-label fw-bold text-dark mb-2">
                                <i class="bi bi-bank me-1 text-primary"></i> 1. Pilih Bank Tujuan Transfer Resmi Sekolah :
                            </label>
                        <p class="text-muted small mb-3">Silakan klik pada salah satu pilihan bank di bawah ini untuk
                            melihat nomor rekening resmi tujuan transfer.</p>

                        <div class="row g-3">
                            @forelse($banks as $bank)
                                <div class="col-6 col-md-4">
                                    <input type="radio" name="bank_tujuan_pilihan" id="bank_{{ $bank->id }}"
                                        value="{{ $bank->id }}" class="btn-check" required
                                        onchange="tampilkanRekeningTujuan('{{ $bank->id }}', '{{ $bank->nama_bank }}', '{{ $bank->nomor_rekening }}', '{{ $bank->atas_nama }}', '{{ $bank->keterangan }}')">

                                    <label class="card h-100 p-3 text-center border-2 style-bank-card"
                                        for="bank_{{ $bank->id }}" style="cursor: pointer;">

                                        <div class="mb-2 d-flex align-items-center justify-content-center"
                                            style="height: 50px;">
                                            @if ($bank->logo && \Storage::disk('public')->exists($bank->logo))
                                                <img src="{{ asset('storage/' . $bank->logo) }}"
                                                    alt="Logo {{ $bank->nama_bank }}"
                                                    style="max-height: 40px; max-width: 100%; object-fit: contain;">
                                            @else
                                                <div class="fs-2">🏦</div>
                                            @endif
                                        </div>
                                        <div class="fw-bold text-dark small mb-0">{{ $bank->nama_bank }}</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">Klik untuk Pilih</small>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12 text-muted small fst-italic">Belum ada bank resmi yang diaktifkan oleh
                                    admin.</div>
                            @endforelse
                        </div>

                        <div id="kotak-detail-rekening" class="card mt-3 border-0 bg-white shadow-sm d-none">
                            <div class="card-body p-3 border-start border-primary border-4 rounded-end">
                                <h6 class="fw-bold text-primary mb-3 small text-uppercase tracking-wider">Silakan Transfer
                                    Ke Rekening Berikut:</h6>
                                <div class="row g-2 small">
                                    <div class="col-4 text-muted">Nama Bank:</div>
                                    <div class="col-8 fw-bold text-dark" id="txt-detail-bank">-</div>

                                    <div class="col-4 text-muted align-middle">No. Rekening / VA:</div>
                                    <div class="col-8">
                                        <span class="fw-bold text-danger fs-5 font-monospace me-2"
                                            id="txt-detail-rek">-</span>
                                    </div>

                                    <div class="col-4 text-muted">Atas Nama Pemilik:</div>
                                    <div class="col-8 fw-bold text-dark" id="txt-detail-atas">-</div>

                                    <div id="row-keterangan" class="col-12 mt-2 pt-2 border-top d-none">
                                        <small class="text-muted d-block fw-semibold">Catatan / Petunjuk Tambahan:</small>
                                        <small class="text-secondary fst-italic" id="txt-detail-ket">-</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-cloud-arrow-up me-1"></i> 2. Form Upload Bukti
                        Pembayaran</h6>

                        <input type="hidden" name="bank_id" id="input_hidden_bank_id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Jumlah Transfer (Rp) <span class="text-danger">*</span>
                                    <i class="bi bi-lock-fill text-muted ms-1" style="font-size:.8rem"
                                       title="Ditentukan otomatis oleh sekolah, tidak dapat diubah"></i>
                                </label>
                                {{-- Dikunci: nominal ditentukan sekolah lewat Pengaturan SPMB, bukan diketik user.
                                     Server juga TIDAK mempercayai nilai ini (lihat PembayaranController::store) —
                                     nominal final selalu diambil ulang dari pengaturan aktif, bukan dari form ini. --}}
                                <input type="text" class="form-control bg-light" readonly tabindex="-1"
                                    value="Rp {{ number_format($pengaturan->biaya_pendaftaran ?? 0, 0, ',', '.') }}"
                                    style="cursor:not-allowed;font-weight:600">
                                <small class="text-muted">
                                    Nominal ini ditetapkan otomatis oleh sekolah dan tidak dapat diubah.
                                </small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Bayar <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tanggal_bayar" class="form-control"
                                    value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Bank Pengirim <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="bank_pengirim" class="form-control"
                                    value="{{ old('bank_pengirim') }}" placeholder="Contoh: BCA, Mandiri, BNI" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Rekening Pengirim <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_pengirim" class="form-control"
                                    value="{{ old('nama_pengirim') }}" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label fw-semibold">Upload Bukti Transfer <span
                                        class="text-danger">*</span></label>
                                <input type="file" name="bukti_file" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf" required>
                                <small class="text-muted mt-1 d-block">Format: JPG, PNG, atau PDF (Maksimal 2MB)</small>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success px-4 fw-semibold shadow-sm">
                            <i class="bi bi-send me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        function tampilkanRekeningTujuan(bankId, nama, norek, atasNama, keterangan) {
            // Memunculkan kotak detail bank resmi
            const kotak = document.getElementById('kotak-detail-rekening');
            kotak.classList.remove('d-none');
            const inputBankId = document.getElementById('input_hidden_bank_id');
            if (inputBankId) {
                inputBankId.value = bankId;
            }

            // Mengisi informasi teks detail secara real-time
            document.getElementById('txt-detail-bank').innerText = nama;
            document.getElementById('txt-detail-rek').innerText = norek;
            document.getElementById('txt-detail-atas').innerText = atasNama;

            // Cek apakah ada instruksi tambahan dari admin, tampilkan jika ada
            const rowKet = document.getElementById('row-keterangan');
            if (keterangan && keterangan.trim() !== "") {
                rowKet.classList.remove('d-none');
                document.getElementById('txt-detail-ket').innerText = keterangan;
            } else {
                rowKet.classList.add('d-none');
            }
        }
    </script>

    <style>
        .style-bank-card {
            transition: all 0.2s ease-in-out;
        }

        .style-bank-card:hover {
            border-color: #0d6efd !important;
            background-color: #f8f9fa;
        }

        /* Menandai card bank dengan border biru tebal saat radio button dipilih */
        .btn-check:checked+.style-bank-card {
            border-color: #0d6efd !important;
            background-color: #f0f7ff !important;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }
    </style>

@endsection
