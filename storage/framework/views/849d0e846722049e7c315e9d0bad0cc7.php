<?php $__env->startSection('title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-bell me-2"></i>Notifikasi</h4>
    <?php if($notifikasis->total() > 0): ?>
    <form action="<?php echo e(route('user.notifikasi.baca', 'all')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
    </form>
    <?php endif; ?>
</div>

<?php if($notifikasis->isEmpty()): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-bell-slash" style="font-size:3rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Belum Ada Notifikasi</h5>
            <p class="text-muted">Notifikasi dari panitia PPDB akan muncul di sini.</p>
        </div>
    </div>
<?php else: ?>
    <?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card mb-2 <?php echo e(!$notif->sudah_dibaca ? 'border-warning' : ''); ?>">
        <div class="card-body py-3">
            <div class="d-flex gap-3 align-items-start">
                
                <div style="width:42px;height:42px;border-radius:10px;flex-shrink:0;
                    background:<?php echo e(!$notif->sudah_dibaca ? '#fff8e1' : '#f8f9fa'); ?>;
                    display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    <?php switch($notif->tipe):
                        case ('pembayaran'): ?> 💳 <?php break; ?>
                        <?php case ('hasil_seleksi'): ?> 🏆 <?php break; ?>
                        <?php case ('daftar_ulang'): ?> 📝 <?php break; ?>
                        <?php default: ?> ℹ️
                    <?php endswitch; ?>
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <?php if(!$notif->sudah_dibaca): ?>
                                <span class="badge bg-warning text-dark me-1" style="font-size:.65rem">BARU</span>
                            <?php endif; ?>
                            <strong><?php echo e($notif->judul); ?></strong>
                        </div>
                        <small class="text-muted ms-2 flex-shrink-0"><?php echo e($notif->created_at->format('d M Y H:i')); ?></small>
                    </div>
                    <p class="text-muted mb-2 mt-1" style="font-size:.88rem"><?php echo e($notif->pesan); ?></p>

                    <div class="d-flex gap-2 align-items-center">
                        <?php if($notif->pendaftaran): ?>
                        <a href="<?php echo e(route('user.pendaftaran.status', $notif->pendaftaran)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-right me-1"></i> Lihat Pendaftaran
                        </a>
                        <?php endif; ?>
                        <?php if(!$notif->sudah_dibaca): ?>
                        <form action="<?php echo e(route('user.notifikasi.baca', $notif)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-check2 me-1"></i> Tandai Dibaca
                            </button>
                        </form>
                        <?php else: ?>
                        <small class="text-muted"><i class="bi bi-check2-all me-1"></i>Dibaca <?php echo e($notif->dibaca_at?->diffForHumans()); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="mt-3">
        <?php echo e($notifikasis->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/user/notifikasi/index.blade.php ENDPATH**/ ?>