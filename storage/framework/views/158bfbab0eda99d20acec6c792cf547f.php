
<?php $__env->startSection('title', 'Hasil Seleksi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Hasil Seleksi</h1>
            <p class="mt-1 text-sm text-slate-500"><?php echo e($pendaftaran->nama_siswa); ?> — <?php echo e($pendaftaran->jenjang); ?> #<?php echo e($pendaftaran->nomor_pendaftaran); ?></p>
        </div>
        <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-3">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-slate-900">Form Penilaian & Keputusan Seleksi</h2>
            </div>
            <div class="p-5 sm:p-6">
                <?php if($hasilSeleksi): ?>
                    <div class="mb-5 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
                        Hasil seleksi sudah pernah diisi. Simpan ulang untuk memperbarui. Notifikasi <strong>tidak</strong> akan dikirim ulang otomatis saat update.
                    </div>
                <?php endif; ?>

                <form action="<?php echo e($hasilSeleksi
                    ? route('admin.hasil_seleksi.update', $hasilSeleksi)
                    : route('admin.hasil_seleksi.store', $pendaftaran)); ?>" method="POST" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <?php if($hasilSeleksi): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nilaiKuis" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Nilai Tes <span class="font-normal text-slate-500">(0–100, opsional)</span>
                            </label>
                            <input type="number" name="nilai_kuis" id="nilaiKuis" min="0" max="100" step="0.5"
                                value="<?php echo e(old('nilai_kuis', $hasilSeleksi?->nilai_kuis)); ?>" oninput="hitungNilaiAkhir()"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 <?php $__errorArgs = ['nilai_kuis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['nilai_kuis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="nilaiWawancara" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Nilai Wawancara <span class="font-normal text-slate-500">(0–100, opsional)</span>
                            </label>
                            <input type="number" name="nilai_wawancara" id="nilaiWawancara" min="0" max="100" step="0.5"
                                value="<?php echo e(old('nilai_wawancara', $hasilSeleksi?->nilai_wawancara)); ?>" oninput="hitungNilaiAkhir()"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 <?php $__errorArgs = ['nilai_wawancara'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['nilai_wawancara'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="max-w-xs">
                        <label for="nilaiAkhirDisplay" class="mb-1.5 block text-sm font-medium text-slate-700">Nilai Akhir <span class="font-normal text-slate-500">(rata-rata otomatis)</span></label>
                        <div class="flex">
                            <input type="text" id="nilaiAkhirDisplay" value="<?php echo e($hasilSeleksi?->nilai_akhir ?? '-'); ?>" readonly
                                class="min-w-0 flex-1 rounded-l-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm font-semibold text-slate-800">
                            <span class="inline-flex items-center rounded-r-lg border border-l-0 border-slate-200 bg-slate-50 px-3 text-sm text-slate-500">/ 100</span>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-5">
                        <fieldset>
                            <legend class="mb-2 block text-sm font-medium text-slate-700">Keputusan Seleksi <span class="text-rose-600">*</span></legend>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" class="peer sr-only" name="keputusan" value="lulus"
                                        <?php echo e(old('keputusan', $hasilSeleksi?->keputusan) === 'lulus' ? 'checked' : ''); ?> required>
                                    <span class="flex justify-center rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition-colors peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:bg-slate-50">LULUS</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" class="peer sr-only" name="keputusan" value="tidak_lulus"
                                        <?php echo e(old('keputusan', $hasilSeleksi?->keputusan) === 'tidak_lulus' ? 'checked' : ''); ?>>
                                    <span class="flex justify-center rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition-colors peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 hover:bg-slate-50">TIDAK LULUS</span>
                                </label>
                            </div>
                        </fieldset>
                        <?php $__errorArgs = ['keputusan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="catatan" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan <span class="font-normal text-slate-500">(terlihat oleh user)</span></label>
                        <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Ananda menunjukkan potensi yang baik..."
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?php echo e(old('catatan', $hasilSeleksi?->catatan)); ?></textarea>
                        <?php $__errorArgs = ['catatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-emerald-700">
                        <?php echo e($hasilSeleksi ? 'Perbarui Hasil Seleksi' : 'Simpan & Kirim Notifikasi ke User'); ?>

                    </button>
                    <?php if(!$hasilSeleksi): ?>
                        <p class="text-center text-xs text-slate-500">Notifikasi hasil seleksi akan otomatis terkirim ke user saat pertama kali disimpan.</p>
                    <?php endif; ?>
                </form>
            </div>
        </section>

        <aside class="space-y-4 xl:col-span-2">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Data Calon Siswa</h2>
                </div>
                <dl class="divide-y divide-slate-100 px-5">
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Nama</dt><dd class="text-right font-medium text-slate-900"><?php echo e($pendaftaran->nama_siswa); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Jenjang</dt><dd class="text-right font-medium text-slate-900"><?php echo e($pendaftaran->jenjang); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Jenis Kelamin</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Tanggal Lahir</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->tanggal_lahir->format('d M Y')); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Umur</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->umurSiswa()); ?> tahun</dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Asal Sekolah</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->asal_sekolah ?? '-'); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Nama Ayah</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->nama_ayah); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Nama Ibu</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->nama_ibu); ?></dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Status Berkas</h2>
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span class="text-slate-600">Pembayaran</span>
                    <?php if($pendaftaran->pembayaran): ?>
                        <?php
                            $paymentStatus = $pendaftaran->pembayaran->status_verifikasi;
                            $paymentClass = $paymentStatus === 'diterima' ? 'bg-emerald-50 text-emerald-700' : ($paymentStatus === 'ditolak' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700');
                        ?>
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium <?php echo e($paymentClass); ?>"><?php echo e(ucfirst($paymentStatus)); ?></span>
                    <?php else: ?>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Belum Upload</span>
                    <?php endif; ?>
                </div>
            </section>

            <?php if($hasilSeleksi): ?>
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h2 class="text-sm font-semibold text-slate-900">Riwayat Penilaian</h2>
                    </div>
                    <dl class="divide-y divide-slate-100 px-5">
                        <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Dinilai oleh</dt><dd class="text-right text-slate-800"><?php echo e($hasilSeleksi->penilai?->name ?? '-'); ?></dd></div>
                        <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Waktu Penilaian</dt><dd class="text-right text-slate-800"><?php echo e($hasilSeleksi->dinilai_at?->format('d M Y H:i') ?? '-'); ?></dd></div>
                        <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Keputusan Lama</dt><dd class="text-right font-medium text-slate-800"><?php echo e(ucfirst(str_replace('_', ' ', $hasilSeleksi->keputusan))); ?></dd></div>
                    </dl>
                </section>
            <?php endif; ?>
        </aside>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            function hitungNilaiAkhir() {
                const kuis = parseFloat(document.getElementById('nilaiKuis').value);
                const wawancara = parseFloat(document.getElementById('nilaiWawancara').value);
                const display = document.getElementById('nilaiAkhirDisplay');

                const values = [kuis, wawancara].filter(value => !isNaN(value));
                if (values.length === 0) {
                    display.value = '-';
                    return;
                }

                display.value = (values.reduce((a, b) => a + b, 0) / values.length).toFixed(2);
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\hasil_seleksi\show.blade.php ENDPATH**/ ?>