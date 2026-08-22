<?php $__env->startSection('title', 'Riwayat Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-bell me-2"></i>Riwayat Notifikasi Terkirim</h4>
            <small class="text-muted">Semua notifikasi yang dikirim ke user</small>
        </div>
        <span class="badge bg-secondary">Total: <?php echo e($notifikasis->total()); ?></span>
    </div>

    <?php if($notifikasis->isEmpty()): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell-slash" style="font-size:3rem;color:#ccc"></i>
                <h5 class="mt-3 text-muted">Belum Ada Notifikasi</h5>
                <p class="text-muted">Notifikasi yang Anda kirim ke user akan tampil di sini.</p>
            </div>
        </div>
    <?php else: ?>
        
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <input type="text" name="search"  class="form-control form-control-sm"
                            value="<?php echo e(request('search')); ?>" 
                            placeholder="Cari nama user atau judul...">
                    </div>
                    <div class="col-md-2">
                        <select name="tipe" class="form-select form-select-sm"> 
                            <option value="">Semua Tipe</option>
                            <?php $__currentLoopData = ['info', 'pembayaran', 'hasil_seleksi', 'daftar_ulang', 'umum']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($t); ?>" <?php echo e(request('tipe') === $t ? 'selected' : ''); ?>>
                                    
                                    <?php echo e(ucfirst(str_replace('_', ' ', $t))); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-1">
                        <a href="<?php echo e(route('admin.notifikasi.index')); ?>" class="btn btn-outline-secondary btn-sm w-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Penerima</th>
                                <th>Tipe</th>
                                <th>Judul & Pesan</th>
                                <th>Status Baca</th>
                                <th>Waktu Kirim</th>
                                <th>Pendaftaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="text-muted"><?php echo e($notifikasis->firstItem() + $i); ?></td>

                                    
                                    <td>
                                        <div class="fw-semibold"><?php echo e($notif->user->name); ?></div>
                                        <small class="text-muted"><?php echo e($notif->user->email); ?></small>
                                    </td>

                                    
                                    <td>
                                        <span
                                            class="badge
                                    <?php switch($notif->tipe):
                                        case ('pembayaran'): ?> bg-warning text-dark <?php break; ?>
                                        <?php case ('hasil_seleksi'): ?> bg-success <?php break; ?>
                                        <?php case ('daftar_ulang'): ?> bg-primary <?php break; ?>
                                        <?php default: ?> bg-secondary
                                    <?php endswitch; ?>">
                                            <?php switch($notif->tipe):
                                                case ('pembayaran'): ?>
                                                    💳
                                                <?php break; ?>

                                                <?php case ('hasil_seleksi'): ?>
                                                    🏆
                                                <?php break; ?>

                                                <?php case ('daftar_ulang'): ?>
                                                    📝
                                                <?php break; ?>

                                                <?php default: ?>
                                                    ℹ️
                                            <?php endswitch; ?>
                                            <?php echo e(ucfirst(str_replace('_', ' ', $notif->tipe))); ?>

                                        </span>
                                    </td>

                                    
                                    <td>
                                        <div class="fw-semibold" style="font-size:.9rem"><?php echo e($notif->judul); ?></div>
                                        <small class="text-muted"
                                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                                            <?php echo e($notif->pesan); ?>

                                        </small>
                                    </td>

                                    
                                    <td class="text-center">
                                        <?php if($notif->sudah_dibaca): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check2-all me-1"></i>Dibaca
                                            </span>
                                            <br><small
                                                class="text-muted"><?php echo e($notif->dibaca_at?->format('d M H:i')); ?></small>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-clock me-1"></i>Belum Dibaca
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    
                                    <td>
                                        <div style="font-size:.85rem"><?php echo e($notif->created_at->format('d M Y')); ?></div>
                                        <small class="text-muted"><?php echo e($notif->created_at->format('H:i')); ?></small>
                                    </td>

                                    
                                    <td>
                                        <?php if($notif->pendaftaran): ?>
                                            <a href="<?php echo e(route('admin.pendaftaran.show', $notif->pendaftaran)); ?>"
                                                class="btn btn-sm btn-outline-primary"
                                                title="<?php echo e($notif->pendaftaran->nomor_pendaftaran); ?>">
                                                <i class="bi bi-eye"></i>
                                                <span style="font-size:.75rem"><?php echo e($notif->pendaftaran->nama_siswa); ?></span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($notifikasis->hasPages()): ?>
                <div class="card-footer">
                    <?php echo e($notifikasis->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>

        
        <div class="row mt-3">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#1a6b3a"><?php echo e($notifikasis->total()); ?></div>
                        <small class="text-muted">Total Terkirim</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#148f77">
                            <?php echo e($notifikasis->getCollection()->where('sudah_dibaca', true)->count()); ?>

                        </div>
                        <small class="text-muted">Sudah Dibaca (halaman ini)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#d68910">
                            <?php echo e($notifikasis->getCollection()->where('sudah_dibaca', false)->count()); ?>

                        </div>
                        <small class="text-muted">Belum Dibaca (halaman ini)</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/notifikasi/index.blade.php ENDPATH**/ ?>