<?php $__env->startSection('title', 'Edit Pengaturan PPDB'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Pengaturan PPDB</h1>
        <p class="text-sm text-slate-500 mt-1">
            <?php echo e($pengaturan->jenjang); ?> — Tahun Ajaran <?php echo e($pengaturan->tahun_ajaran); ?>

        </p>
    </div>

    <a href="<?php echo e(route('admin.pengaturan.index')); ?>"
       class="inline-flex items-center justify-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali
    </a>
</div>

<form action="<?php echo e(route('admin.pengaturan.update', $pengaturan)); ?>" method="POST" class="max-w-4xl">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <input type="hidden" name="jenjang" value="<?php echo e($pengaturan->jenjang); ?>">
    <input type="hidden" name="tahun_ajaran" value="<?php echo e($pengaturan->tahun_ajaran); ?>">

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

        
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M3 21h18"></path>
                        <path d="M4 10h16"></path>
                        <path d="M5 21V10l7-6 7 6v11"></path>
                        <path d="M9 21v-6h6v6"></path>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900"><?php echo e($pengaturan->jenjang); ?> <?php echo e($pengaturan->tahun_ajaran); ?></h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui konfigurasi pendaftaran dan biaya</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold shrink-0 self-start sm:self-auto
                         <?php echo e($pengaturan->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e($pengaturan->is_aktif ? 'bg-emerald-500' : 'bg-slate-400'); ?>"></span>
                <?php echo e($pengaturan->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

            </span>
        </div>

        
        <div class="p-6 space-y-5">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                
                <div>
                    <label for="tanggal_buka" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Buka Pendaftaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_buka" name="tanggal_buka" required
                           value="<?php echo e(old('tanggal_buka', $pengaturan->tanggal_buka?->format('Y-m-d'))); ?>"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 <?php $__errorArgs = ['tanggal_buka'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['tanggal_buka'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-rose-600 mt-1.5"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="tanggal_tutup" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Tutup Pendaftaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_tutup" name="tanggal_tutup" required
                           value="<?php echo e(old('tanggal_tutup', $pengaturan->tanggal_tutup?->format('Y-m-d'))); ?>"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 <?php $__errorArgs = ['tanggal_tutup'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['tanggal_tutup'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-rose-600 mt-1.5"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="biaya_pendaftaran" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Biaya Pendaftaran (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="biaya_pendaftaran" name="biaya_pendaftaran" min="0" required
                           value="<?php echo e(old('biaya_pendaftaran', $pengaturan->biaya_pendaftaran)); ?>"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 <?php $__errorArgs = ['biaya_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['biaya_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-rose-600 mt-1.5"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-1.5">Status PPDB</span>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($pengaturan->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600'); ?>">
                            <?php echo e($pengaturan->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

                        </span>
                        <p class="mt-2 text-xs text-slate-500">Status hanya dapat diubah oleh Kepala Sekolah melalui dashboard.</p>
                    </div>
                </div>

            </div>

            
            <div>
                <label for="link_grup_wa" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Link Grup WA Jenjang <span class="text-emerald-600 font-semibold">(Khusus Lulus)</span>
                </label>
                <input type="url" id="link_grup_wa" name="link_grup_wa"
                       value="<?php echo e(old('link_grup_wa', $pengaturan->link_grup_wa)); ?>"
                       placeholder="https://chat.whatsapp.com/..."
                       class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 outline-none transition focus:ring-2 <?php $__errorArgs = ['link_grup_wa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 <?php else: ?> border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php $__errorArgs = ['link_grup_wa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-rose-600 mt-1.5"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <p class="text-xs text-slate-500 mt-1.5 flex items-start gap-1.5">
                    <svg class="w-4 h-4 shrink-0 mt-px" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>
                        Link ini otomatis muncul di <strong class="font-semibold text-slate-700">Langkah 6</strong> — hanya untuk peserta yang dinyatakan <strong class="font-semibold text-slate-700">lulus</strong>.
                        Berbeda dengan Link WA Umum (Langkah 4) yang berlaku umum.
                    </span>
                </p>
            </div>

            
            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan Tambahan</label>
                <textarea id="keterangan" name="keterangan" rows="3"
                          placeholder="Opsional: info tambahan tentang PPDB jenjang ini"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?php echo e(old('keterangan', $pengaturan->keterangan)); ?></textarea>
            </div>

        </div>

        
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-slate-500">
                Perubahan akan langsung diterapkan pada jenjang <?php echo e($pengaturan->jenjang); ?>.
            </p>

            <div class="flex items-center justify-end gap-2 shrink-0">
                <a href="<?php echo e(route('admin.pengaturan.index')); ?>"
                   class="inline-flex items-center justify-center gap-2 border border-slate-300 text-slate-700 hover:bg-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </div>

    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\pengaturan\edit.blade.php ENDPATH**/ ?>