<?php $__env->startSection('title', 'Data Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Data Pendaftar PPDB</h5>
      
        </a>
    </div>

    
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Cari Nama / No. Pendaftaran</label>
                <input type="text" name="search" class="form-control form-control-sm" value="<?php echo e(request('search')); ?>" placeholder="Ketik nama atau nomor...">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Jenjang</label>
                <select name="jenjang" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($j); ?>" <?php echo e(request('jenjang') === $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="submitted" <?php echo e(request('status') === 'submitted' ? 'selected' : ''); ?>>Submitted</option>
                    <option value="review" <?php echo e(request('status') === 'review' ? 'selected' : ''); ?>>Review</option>
                    <option value="lulus" <?php echo e(request('status') === 'lulus' ? 'selected' : ''); ?>>Lulus</option>
                    <option value="tidak_lulus" <?php echo e(request('status') === 'tidak_lulus' ? 'selected' : ''); ?>>Tidak Lulus</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
            <div class="col-md-1">
                <a href="<?php echo e(route('admin.pendaftaran.index')); ?>" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Siswa</th>
                        <th>Jenjang</th>
                        <th>Orang Tua / WA</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-muted"><?php echo e($pendaftarans->firstItem() + $i); ?></td>
                        <td><small class="font-monospace"><?php echo e($p->nomor_pendaftaran); ?></small></td>
                        <td>
                            <div class="fw-semibold"><?php echo e($p->nama_siswa); ?></div>
                            <small class="text-muted"><?php echo e($p->umurSiswa()); ?> tahun | <?php echo e($p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></small>
                        </td>
                        <td><span class="badge bg-primary"><?php echo e($p->jenjang); ?></span></td>
                        <td>
                            <div><?php echo e($p->nama_ayah); ?></div>
                            <small><a href="https://wa.me/<?php echo e($p->no_hp_ortu); ?>" target="_blank" class="text-success">
                                <i class="bi bi-whatsapp"></i> <?php echo e($p->no_hp_ortu); ?>

                            </a></small>
                        </td>
                        <td>
                            <?php if($p->pembayaran): ?>
                                <?php if($p->pembayaran->status_verifikasi === 'diterima'): ?>
                                    <span class="badge bg-success">✓ Diterima</span>
                                <?php elseif($p->pembayaran->status_verifikasi === 'ditolak'): ?>
                                    <span class="badge bg-danger">✗ Ditolak</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-secondary">Belum Upload</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="status-<?php echo e($p->status); ?>"><?php echo e($p->labelStatus()); ?></span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('admin.pendaftaran.show', $p)); ?>" class="btn btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('admin.notifikasi.create', $p)); ?>" class="btn btn-outline-warning" title="Kirim Notifikasi">
                                    <i class="bi bi-bell"></i>
                                </a>
                                <form action="<?php echo e(route('admin.pendaftaran.destroy', $p)); ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus data <?php echo e($p->nama_siswa); ?>?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:.5rem"></i>
                            Tidak ada data yang cocok dengan filter.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($pendaftarans->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($pendaftarans->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/pendaftaran/index.blade.php ENDPATH**/ ?>