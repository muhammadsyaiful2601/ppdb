<?php $__env->startSection('title', 'Daftar Ulang'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, #1a6b3a, #148f77);">
        <h5 class="mb-0 text-white">🎉 Selamat! Ananda Diterima di <?php echo e($pendaftaran->jenjang); ?> SD IT NURUL UMMAH TIGO JANGKO</h5>
    </div>
    <div class="card-body">
        <div class="text-center mb-4">
            <div style="font-size:4rem">🎊</div>
            <h4>Alhamdulillah, <?php echo e($pendaftaran->nama_siswa); ?> Dinyatakan LULUS!</h4>
            <p class="text-muted">Silakan lakukan daftar ulang untuk mengkonfirmasi keikutsertaan Anda.</p>
        </div>

        <?php if($daftarUlang?->sudah_daftar_ulang): ?>
            <div class="alert alert-success text-center">
                ✅ Daftar ulang telah dikonfirmasi pada <?php echo e($daftarUlang->daftar_ulang_at->format('d F Y H:i')); ?>

            </div>
        <?php else: ?>
            <form action="<?php echo e(route('user.daftar_ulang.konfirmasi', $pendaftaran)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-success btn-lg w-100 mb-3"
                        onclick="return confirm('Konfirmasi daftar ulang?')">
                    <i class="bi bi-check-circle me-2"></i> Konfirmasi Daftar Ulang
                </button>
            </form>
        <?php endif; ?>

        
        <?php if($daftarUlang?->link_grup_wa): ?>
        <div class="card bg-success bg-opacity-10 border-success mt-3">
            <div class="card-body text-center">
                <h6 class="text-success"><i class="bi bi-whatsapp me-1"></i> Bergabung ke Grup WhatsApp</h6>
                <a href="<?php echo e($daftarUlang->link_grup_wa); ?>" target="_blank" class="btn btn-success">
                    <i class="bi bi-whatsapp me-1"></i> Gabung Grup WA Orang Tua Siswa Baru
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/user/daftar_ulang/show.blade.php ENDPATH**/ ?>