<?php $__env->startSection('title', 'Profil Admin'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.profil-avatar {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, #1a6b3a, #148f77);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.form-label { font-size: .82rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
.form-control {
    border: 1.5px solid #e0e8f0; border-radius: 10px;
    font-size: .88rem; background: #f8fafc;
    transition: border-color .2s, box-shadow .2s;
}
.form-control:focus {
    border-color: #1a6b3a;
    box-shadow: 0 0 0 3px rgba(26,107,58,.1);
    background: #fff;
}
.form-control:disabled { background: #f0f4f8; color: #6c757d; }
.section-card {
    background: #fff; border: 0.5px solid #e0e8f0;
    border-radius: 14px; overflow: hidden; margin-bottom: 1rem;
}
.section-head {
    padding: 14px 20px; border-bottom: 1px solid #e0e8f0;
    background: #f8fafc; display: flex; align-items: center; gap: 8px;
    font-size: .9rem; font-weight: 600; color: #1a6b3a;
}
.section-body { padding: 20px; }
.btn-simpan {
    background: #1a6b3a; color: #fff; border: none;
    border-radius: 10px; padding: 10px 24px;
    font-size: .88rem; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: background .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.btn-simpan:hover { background: #145230; }
.btn-password {
    background: #fff3cd; color: #7c5700; border: 1.5px solid #f39c12;
    border-radius: 10px; padding: 10px 24px;
    font-size: .88rem; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: background .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.btn-password:hover { background: #fef3c7; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">
        <i class="bi bi-person-circle me-2" style="color:#1a6b3a"></i>
        Profil Saya
    </h5>
</div>



<div class="row g-3" style="max-width:700px">
<div class="col-12">

    
    <div class="section-card">
        <div class="section-head">
            <i class="bi bi-person-fill"></i> Informasi Akun
        </div>
        <div class="section-body">

            
            <div class="d-flex align-items-center gap-3 mb-4 pb-3"
                 style="border-bottom:1px solid #f0f4f8">
                <div class="profil-avatar">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div>
                    <div style="font-size:1.1rem;font-weight:600">
                        <?php echo e(auth()->user()->name); ?>

                    </div>
                    <div style="font-size:.82rem;color:#6c757d">
                        <?php echo e(auth()->user()->email); ?>

                    </div>
                    <span class="badge mt-1"
                          style="background:#e8f5ee;color:#1a6b3a;font-size:.72rem">
                        <i class="bi bi-shield-check me-1"></i>
                        Administrator
                    </span>
                </div>
            </div>

            
            <form action="<?php echo e(route('admin.profil.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name"
                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('name', auth()->user()->name)); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email"
                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('email', auth()->user()->email)); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="Administrator" disabled>
                        <div style="font-size:.75rem;color:#9ca3af;margin-top:4px">
                            Role tidak dapat diubah dari halaman ini.
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn-simpan">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="section-card">
        <div class="section-head" style="color:#7c5700">
            <i class="bi bi-shield-lock"></i> Ganti Password
        </div>
        <div class="section-body">

            <div class="alert py-2 mb-3"
                 style="background:#fff8e1;border:1px solid #f39c12;border-radius:8px;font-size:.82rem;color:#7c5700">
                <i class="bi bi-info-circle me-1"></i>
                Gunakan password yang kuat dan tidak mudah ditebak. Minimal 8 karakter.
            </div>

            <form action="<?php echo e(route('admin.profil.password')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama"
                               class="form-control <?php $__errorArgs = ['password_lama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Masukkan password saat ini" required>
                        <?php $__errorArgs = ['password_lama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                               class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Min. 8 karakter" required>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password baru" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn-password">
                        <i class="bi bi-key"></i> Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/profil/show.blade.php ENDPATH**/ ?>