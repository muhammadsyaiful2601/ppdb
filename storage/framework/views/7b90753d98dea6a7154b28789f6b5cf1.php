<?php $__env->startSection('title', 'Bukti Pembayaran'); ?>

<?php $__env->startSection('content'); ?>

    <div class="card shadow-sm">
        
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2"></i>Bukti Pembayaran</h5>
                
                <small class="text-muted">
                    <?php echo e($pendaftaran->nama_siswa); ?> — <?php echo e($pendaftaran->jenjang); ?> #<?php echo e($pendaftaran->nomor_pendaftaran); ?>

                </small>
            </div>
            
            <a href="<?php echo e(route('user.pendaftaran.index')); ?>" class="btn btn-sm btn-light shadow-sm fw-bold border text-dark">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            
            <?php if($pengaturan): ?>
                <div class="alert alert-info d-flex align-items-center border-0 shadow-sm">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>
                        Biaya pendaftaran yang harus dibayar: <strong>Rp
                            <?php echo e(number_format($pengaturan->biaya_pendaftaran, 0, ',', '.')); ?></strong>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if($pendaftaran->pembayaran): ?>
                <div
                    class="alert <?php echo e($pendaftaran->pembayaran->status_verifikasi === 'diterima' ? 'alert-success' : ($pendaftaran->pembayaran->status_verifikasi === 'ditolak' ? 'alert-danger' : 'alert-warning')); ?> border-0 shadow-sm">
                    <?php if($pendaftaran->pembayaran->status_verifikasi === 'diterima'): ?>
                        <i class="bi bi-check-circle-fill me-2"></i> Pembayaran Anda telah <strong>diterima</strong> oleh
                        admin.
                    <?php elseif($pendaftaran->pembayaran->status_verifikasi === 'ditolak'): ?>
                        <i class="bi bi-x-circle-fill me-2"></i> Pembayaran <strong>ditolak</strong>. Alasan:
                        <?php echo e($pendaftaran->pembayaran->keterangan); ?>

                        <br><small class="ms-4">Silakan upload ulang bukti pembayaran yang benar.</small>
                    <?php else: ?>
                        <i class="bi bi-clock-history me-2"></i> Bukti pembayaran sedang <strong>menunggu
                            verifikasi</strong> admin. Mohon tunggu.
                    <?php endif; ?>
                </div>

                
                <div class="mb-4 p-3 border rounded bg-light">
                    <label class="fw-bold mb-2">Bukti Saat Ini:</label><br>
                    <a href="<?php echo e($pendaftaran->pembayaran->urlBukti()); ?>" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye me-1"></i> Lihat File Bukti
                    </a>
                </div>
            <?php endif; ?>

            
            <?php if(!$pendaftaran->pembayaran || $pendaftaran->pembayaran->status_verifikasi !== 'diterima'): ?>
                <form action="<?php echo e(route('user.pembayaran.store', $pendaftaran)); ?>" method="POST"
                    enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="mt-2">

                        <div class="mb-4 bg-light p-3 rounded border shadow-sm">
                            <label class="form-label fw-bold text-dark mb-2">
                                <i class="bi bi-bank me-1 text-primary"></i> 1. Pilih Bank Tujuan Transfer Resmi Sekolah :
                            </label>
                        <p class="text-muted small mb-3">Silakan klik pada salah satu pilihan bank di bawah ini untuk
                            melihat nomor rekening resmi tujuan transfer.</p>

                        <div class="row g-3">
                            <?php $__empty_1 = true; $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col-6 col-md-4">
                                    <input type="radio" name="bank_tujuan_pilihan" id="bank_<?php echo e($bank->id); ?>"
                                        value="<?php echo e($bank->id); ?>" class="btn-check" required
                                        onchange="tampilkanRekeningTujuan('<?php echo e($bank->id); ?>', '<?php echo e($bank->nama_bank); ?>', '<?php echo e($bank->nomor_rekening); ?>', '<?php echo e($bank->atas_nama); ?>', '<?php echo e($bank->keterangan); ?>')">

                                    <label class="card h-100 p-3 text-center border-2 style-bank-card"
                                        for="bank_<?php echo e($bank->id); ?>" style="cursor: pointer;">

                                        <div class="mb-2 d-flex align-items-center justify-content-center"
                                            style="height: 50px;">
                                            <?php if($bank->logo && \Storage::disk('public')->exists($bank->logo)): ?>
                                                <img src="<?php echo e(asset('storage/' . $bank->logo)); ?>"
                                                    alt="Logo <?php echo e($bank->nama_bank); ?>"
                                                    style="max-height: 40px; max-width: 100%; object-fit: contain;">
                                            <?php else: ?>
                                                <div class="fs-2">🏦</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="fw-bold text-dark small mb-0"><?php echo e($bank->nama_bank); ?></div>
                                        <small class="text-muted" style="font-size: 0.7rem;">Klik untuk Pilih</small>
                                    </label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-12 text-muted small fst-italic">Belum ada bank resmi yang diaktifkan oleh
                                    admin.</div>
                            <?php endif; ?>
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
                                
                                <input type="text" class="form-control bg-light" readonly tabindex="-1"
                                    value="Rp <?php echo e(number_format($pengaturan->biaya_pendaftaran ?? 0, 0, ',', '.')); ?>"
                                    style="cursor:not-allowed;font-weight:600">
                                <small class="text-muted">
                                    Nominal ini ditetapkan otomatis oleh sekolah dan tidak dapat diubah.
                                </small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Bayar <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tanggal_bayar" class="form-control"
                                    value="<?php echo e(old('tanggal_bayar', date('Y-m-d'))); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Bank Pengirim <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="bank_pengirim" class="form-control"
                                    value="<?php echo e(old('bank_pengirim')); ?>" placeholder="Contoh: BCA, Mandiri, BNI" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Rekening Pengirim <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_pengirim" class="form-control"
                                    value="<?php echo e(old('nama_pengirim')); ?>" placeholder="Contoh: Budi Santoso" required>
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
            <?php endif; ?>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/user/pembayaran/show.blade.php ENDPATH**/ ?>