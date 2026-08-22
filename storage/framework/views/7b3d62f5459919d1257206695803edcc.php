<?php $__env->startSection('title', 'Edit Pengaturan PPDB'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:650px;margin:auto">
    <div class="card-header d-flex justify-content-between">
        <div>
            <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Edit Pengaturan PPDB</h5>
            <small class="text-white opacity-75"><?php echo e($pengaturan->jenjang); ?> — <?php echo e($pengaturan->tahun_ajaran); ?></small>
        </div>
        <a href="<?php echo e(route('admin.pengaturan.index')); ?>" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('admin.pengaturan.update', $pengaturan)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <input type="hidden" name="jenjang" value="<?php echo e($pengaturan->jenjang); ?>">
            <input type="hidden" name="tahun_ajaran" value="<?php echo e($pengaturan->tahun_ajaran); ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Buka Pendaftaran <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_buka" class="form-control <?php $__errorArgs = ['tanggal_buka'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('tanggal_buka', $pengaturan->tanggal_buka?->format('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['tanggal_buka'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Tutup Pendaftaran <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_tutup" class="form-control <?php $__errorArgs = ['tanggal_tutup'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('tanggal_tutup', $pengaturan->tanggal_tutup?->format('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['tanggal_tutup'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Biaya Pendaftaran (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="biaya_pendaftaran" class="form-control <?php $__errorArgs = ['biaya_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('biaya_pendaftaran', $pengaturan->biaya_pendaftaran)); ?>" min="0" required>
                    <?php $__errorArgs = ['biaya_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status PPDB</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_aktif" id="isAktif" value="1"
                               <?php echo e(old('is_aktif', $pengaturan->is_aktif) ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="isAktif">PPDB Aktif (pendaftaran dibuka)</label>
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Link Grup WA Jenjang <span class="text-success fw-semibold">(Khusus Lulus)</span></label>
                    <input type="url" name="link_grup_wa" class="form-control <?php $__errorArgs = ['link_grup_wa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('link_grup_wa', $pengaturan->link_grup_wa)); ?>"
                           placeholder="https://chat.whatsapp.com/...">
                    <?php $__errorArgs = ['link_grup_wa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        Link ini otomatis muncul di <strong>Langkah 6</strong> — hanya untuk peserta yang dinyatakan <strong>lulus</strong>.
                        Berbeda dengan Link WA Umum (Langkah 4) yang berlaku umum.
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control" rows="2"
                              placeholder="Opsional: info tambahan tentang PPDB jenjang ini"><?php echo e(old('keterangan', $pengaturan->keterangan)); ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="<?php echo e(route('admin.pengaturan.index')); ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/pengaturan/edit.blade.php ENDPATH**/ ?>