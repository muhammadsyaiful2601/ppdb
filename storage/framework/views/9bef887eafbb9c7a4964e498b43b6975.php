
<?php $__env->startSection('title', 'Bukti Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Bukti Pembayaran</h1>
                <p class="mt-1 text-sm text-slate-500">
                    <?php echo e($pendaftaran->nama_siswa); ?> — <?php echo e($pendaftaran->jenjang); ?> #<?php echo e($pendaftaran->nomor_pendaftaran); ?>

                </p>
            </div>
            <a href="<?php echo e(route('user.pendaftaran.index')); ?>"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Kembali
            </a>
        </div>

        <div class="space-y-5 p-5 sm:p-6">
            <?php if($pengaturan): ?>
                <div class="flex items-start gap-3 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
                    </svg>
                    <p>Biaya pendaftaran yang harus dibayar: <strong>Rp <?php echo e(number_format($pengaturan->biaya_pendaftaran, 0, ',', '.')); ?></strong></p>
                </div>
            <?php endif; ?>

            <?php if($pendaftaran->pembayaran): ?>
                <?php
                    $statusPembayaran = $pendaftaran->pembayaran->status_verifikasi;
                    $statusClasses = $statusPembayaran === 'diterima'
                        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                        : ($statusPembayaran === 'ditolak'
                            ? 'border-rose-200 bg-rose-50 text-rose-800'
                            : 'border-amber-200 bg-amber-50 text-amber-800');
                ?>
                <div class="rounded-lg border px-4 py-3 text-sm <?php echo e($statusClasses); ?>">
                    <?php if($statusPembayaran === 'diterima'): ?>
                        Pembayaran Anda telah <strong>diterima</strong> oleh admin.
                    <?php elseif($statusPembayaran === 'ditolak'): ?>
                        Pembayaran <strong>ditolak</strong>. Alasan: <?php echo e($pendaftaran->pembayaran->keterangan); ?>

                        <p class="mt-1">Silakan upload ulang bukti pembayaran yang benar.</p>
                    <?php else: ?>
                        Bukti pembayaran sedang <strong>menunggu verifikasi</strong> admin. Mohon tunggu.
                    <?php endif; ?>
                </div>

                <div class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Bukti saat ini</p>
                        <p class="mt-0.5 text-xs text-slate-500">Buka file yang telah Anda kirim.</p>
                    </div>
                    <a href="<?php echo e($pendaftaran->pembayaran->urlBukti()); ?>" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100">
                        Lihat File Bukti
                    </a>
                </div>
            <?php endif; ?>

            <?php if(!$pendaftaran->pembayaran || $pendaftaran->pembayaran->status_verifikasi !== 'diterima'): ?>
                <form action="<?php echo e(route('user.pembayaran.store', $pendaftaran)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <section class="rounded-xl border border-slate-200 p-4 sm:p-5">
                        <div class="mb-1">
                            <h2 class="text-base font-semibold text-slate-900">1. Pilih Bank Tujuan Transfer</h2>
                            <p class="mt-1 text-sm text-slate-500">Pilih salah satu bank resmi sekolah untuk melihat detail rekening tujuan.</p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <?php $__empty_1 = true; $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div>
                                    <input type="radio" name="bank_tujuan_pilihan" id="bank_<?php echo e($bank->id); ?>"
                                        value="<?php echo e($bank->id); ?>" class="peer sr-only" required
                                        onchange="tampilkanRekeningTujuan('<?php echo e($bank->id); ?>', '<?php echo e($bank->nama_bank); ?>', '<?php echo e($bank->nomor_rekening); ?>', '<?php echo e($bank->atas_nama); ?>', '<?php echo e($bank->keterangan); ?>')">
                                    <label for="bank_<?php echo e($bank->id); ?>"
                                        class="flex h-full cursor-pointer flex-col items-center rounded-lg border border-slate-200 bg-white p-4 text-center transition hover:border-emerald-300 hover:bg-emerald-50/40 peer-checked:border-emerald-600 peer-checked:bg-emerald-50/60 peer-checked:ring-2 peer-checked:ring-emerald-500/20">
                                        <span class="mb-3 flex h-12 w-full items-center justify-center">
                                            <?php if($bank->logo && \Storage::disk('public')->exists($bank->logo)): ?>
                                                <img src="<?php echo e(asset('storage/' . $bank->logo)); ?>" alt="Logo <?php echo e($bank->nama_bank); ?>"
                                                    class="max-h-10 max-w-full object-contain">
                                            <?php else: ?>
                                                <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10V7l7-4 7 4v3m-14 0v9m4-9v9m4-9v9m4-9v9M3 21h18M2 19h20" />
                                                </svg>
                                            <?php endif; ?>
                                        </span>
                                        <span class="text-sm font-semibold text-slate-800"><?php echo e($bank->nama_bank); ?></span>
                                        <span class="mt-1 text-xs text-slate-500">Klik untuk memilih</span>
                                    </label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="col-span-full rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                    Belum ada bank resmi yang diaktifkan oleh admin.
                                </p>
                            <?php endif; ?>
                        </div>

                        <div id="kotak-detail-rekening" class="mt-4 hidden rounded-lg border border-emerald-200 bg-emerald-50/50 p-4">
                            <h3 class="mb-3 text-xs font-semibold uppercase tracking-wide text-emerald-800">Silakan transfer ke rekening berikut</h3>
                            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs text-slate-500">Nama Bank</dt>
                                    <dd id="txt-detail-bank" class="mt-0.5 font-semibold text-slate-900">-</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">No. Rekening / VA</dt>
                                    <dd id="txt-detail-rek" class="mt-0.5 font-mono text-lg font-bold text-slate-900">-</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Atas Nama Pemilik</dt>
                                    <dd id="txt-detail-atas" class="mt-0.5 font-semibold text-slate-900">-</dd>
                                </div>
                                <div id="row-keterangan" class="hidden border-t border-emerald-200 pt-2 sm:col-span-2">
                                    <dt class="text-xs font-medium text-slate-600">Catatan / Petunjuk Tambahan</dt>
                                    <dd id="txt-detail-ket" class="mt-0.5 text-sm text-slate-600">-</dd>
                                </div>
                            </dl>
                        </div>
                    </section>

                    <input type="hidden" name="bank_id" id="input_hidden_bank_id">

                    <section class="space-y-4">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">2. Form Upload Bukti Pembayaran</h2>
                            <p class="mt-1 text-sm text-slate-500">Isi detail transfer dan unggah bukti pembayaran Anda.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah Transfer (Rp) <span class="text-rose-600">*</span></label>
                                <input type="text" readonly tabindex="-1"
                                    value="Rp <?php echo e(number_format($pengaturan->biaya_pendaftaran ?? 0, 0, ',', '.')); ?>"
                                    class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm font-semibold text-slate-700">
                                <p class="mt-1.5 text-xs text-slate-500">Nominal ditetapkan otomatis oleh sekolah dan tidak dapat diubah.</p>
                            </div>
                            <div>
                                <label for="tanggal_bayar" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal Bayar <span class="text-rose-600">*</span></label>
                                <input id="tanggal_bayar" type="date" name="tanggal_bayar" value="<?php echo e(old('tanggal_bayar', date('Y-m-d'))); ?>" required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                <?php $__errorArgs = ['tanggal_bayar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="bank_pengirim" class="mb-1.5 block text-sm font-medium text-slate-700">Bank Pengirim <span class="text-rose-600">*</span></label>
                                <input id="bank_pengirim" type="text" name="bank_pengirim" value="<?php echo e(old('bank_pengirim')); ?>" placeholder="Contoh: BCA, Mandiri, BNI" required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                <?php $__errorArgs = ['bank_pengirim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="nama_pengirim" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Rekening Pengirim <span class="text-rose-600">*</span></label>
                                <input id="nama_pengirim" type="text" name="nama_pengirim" value="<?php echo e(old('nama_pengirim')); ?>" placeholder="Contoh: Budi Santoso" required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                <?php $__errorArgs = ['nama_pengirim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="bukti_file" class="mb-1.5 block text-sm font-medium text-slate-700">Upload Bukti Transfer <span class="text-rose-600">*</span></label>
                                <input id="bukti_file" type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" required
                                    class="block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-100 file:px-3 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                                <p class="mt-1.5 text-xs text-slate-500">Format: JPG, PNG, atau PDF (maksimal 2MB).</p>
                                <?php $__errorArgs = ['bukti_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                            Kirim Bukti Pembayaran
                        </button>
                    </section>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function tampilkanRekeningTujuan(bankId, nama, norek, atasNama, keterangan) {
            const kotak = document.getElementById('kotak-detail-rekening');
            kotak.classList.remove('hidden');

            const inputBankId = document.getElementById('input_hidden_bank_id');
            if (inputBankId) inputBankId.value = bankId;

            document.getElementById('txt-detail-bank').innerText = nama;
            document.getElementById('txt-detail-rek').innerText = norek;
            document.getElementById('txt-detail-atas').innerText = atasNama;

            const rowKet = document.getElementById('row-keterangan');
            if (keterangan && keterangan.trim() !== '') {
                rowKet.classList.remove('hidden');
                document.getElementById('txt-detail-ket').innerText = keterangan;
            } else {
                rowKet.classList.add('hidden');
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\user\pembayaran\show.blade.php ENDPATH**/ ?>