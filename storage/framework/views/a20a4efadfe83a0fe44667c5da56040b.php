
<?php $__env->startSection('title', 'Edit Data Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Data Pendaftar</h1>
            <p class="mt-1 text-sm text-slate-500">#<?php echo e($pendaftaran->nomor_pendaftaran); ?> — <?php echo e($pendaftaran->nama_siswa); ?></p>
        </div>
        <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Kembali ke Detail
        </a>
    </div>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-slate-900">Data Calon Siswa</h2>
            </div>
            <form action="<?php echo e(route('admin.pendaftaran.update', $pendaftaran)); ?>" method="POST" class="space-y-5 p-5 sm:p-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nama_siswa" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Siswa <span class="text-rose-600">*</span></label>
                        <input id="nama_siswa" type="text" name="nama_siswa" value="<?php echo e(old('nama_siswa', $pendaftaran->nama_siswa)); ?>" required
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 <?php $__errorArgs = ['nama_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['nama_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="jenjang" class="mb-1.5 block text-sm font-medium text-slate-700">Jenjang <span class="text-rose-600">*</span></label>
                        <select id="jenjang" name="jenjang" required
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 <?php $__errorArgs = ['jenjang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($j); ?>" <?php echo e(old('jenjang', $pendaftaran->jenjang) === $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['jenjang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="no_hp_ortu" class="mb-1.5 block text-sm font-medium text-slate-700">No. HP Orang Tua</label>
                        <input id="no_hp_ortu" type="text" name="no_hp_ortu" value="<?php echo e(old('no_hp_ortu', $pendaftaran->no_hp_ortu)); ?>"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label for="nama_ayah" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Ayah</label>
                        <input id="nama_ayah" type="text" name="nama_ayah" value="<?php echo e(old('nama_ayah', $pendaftaran->nama_ayah)); ?>"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div>
                        <label for="nama_ibu" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Ibu</label>
                        <input id="nama_ibu" type="text" name="nama_ibu" value="<?php echo e(old('nama_ibu', $pendaftaran->nama_ibu)); ?>"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="asal_sekolah" class="mb-1.5 block text-sm font-medium text-slate-700">Asal Sekolah</label>
                        <input id="asal_sekolah" type="text" name="asal_sekolah" value="<?php echo e(old('asal_sekolah', $pendaftaran->asal_sekolah)); ?>"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="alamat" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="2"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?php echo e(old('alamat', $pendaftaran->alamat)); ?></textarea>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <h2 class="text-base font-semibold text-slate-900">Status & Catatan Admin</h2>
                    <div class="mt-4">
                        <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">Status Pendaftaran <span class="text-rose-600">*</span></label>
                        <select id="status" name="status" required
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = [
                                'draft' => 'Draft',
                                'submitted' => 'Submitted',
                                'review' => 'Sedang Direview',
                                'lulus' => 'Lulus',
                                'tidak_lulus' => 'Tidak Lulus',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('status', $pendaftaran->status) === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs leading-relaxed text-amber-800">
                            Mengubah status langsung di sini tidak akan mengirim notifikasi otomatis ke user. Gunakan fitur Hasil Seleksi untuk mengumumkan kelulusan agar notifikasi terkirim.
                        </p>
                    </div>
                    <div class="mt-4">
                        <label for="catatan_admin" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan Admin <span class="font-normal text-slate-500">(terlihat oleh user)</span></label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3" placeholder="Tulis catatan untuk user..."
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?php echo e(old('catatan_admin', $pendaftaran->catatan_admin)); ?></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">Batal</a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">Simpan Perubahan</button>
                </div>
            </form>
        </section>

        <aside class="space-y-4">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Info Pendaftaran</h2>
                </div>
                <dl class="divide-y divide-slate-100 px-5">
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">No. Pendaftaran</dt><dd class="text-right font-mono font-medium text-slate-800"><?php echo e($pendaftaran->nomor_pendaftaran); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Didaftarkan oleh</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->user->name); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Email</dt><dd class="break-all text-right text-slate-800"><?php echo e($pendaftaran->user->email); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Tanggal Daftar</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->created_at->format('d M Y')); ?></dd></div>
                    <div class="flex justify-between gap-3 py-3 text-sm"><dt class="text-slate-500">Terakhir Update</dt><dd class="text-right text-slate-800"><?php echo e($pendaftaran->updated_at->format('d M Y H:i')); ?></dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Aksi Cepat</h2>
                <div class="space-y-2">
                    <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>" class="block rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">Lihat Detail Lengkap</a>
                    <a href="<?php echo e(route('admin.hasil_seleksi.show', $pendaftaran)); ?>" class="block rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">Input Hasil Seleksi</a>
                    <a href="<?php echo e(route('admin.notifikasi.create', $pendaftaran)); ?>" class="block rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">Kirim Notifikasi</a>
                    <a href="https://wa.me/<?php echo e($pendaftaran->no_hp_ortu); ?>" target="_blank" rel="noopener noreferrer" class="block rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">Hubungi via WhatsApp</a>
                </div>
            </section>
        </aside>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\pendaftaran\edit.blade.php ENDPATH**/ ?>