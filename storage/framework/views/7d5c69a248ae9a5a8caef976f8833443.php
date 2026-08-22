<?php $__env->startSection('title', 'Pengaturan PPDB'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan PPDB</h4>
            <small class="text-muted">Kelola konfigurasi pendaftaran per jenjang</small>
        </div>
    </div>

    
    <div class="card mb-4 overflow-hidden" style="border:1px solid #9FE1CB">
        
        <div class="card-header d-flex align-items-center gap-3 py-3"
            style="background:#E1F5EE; border-bottom:1px solid #9FE1CB">
            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                style="width:40px;height:40px;background:#1D9E75">
                <i class="bi bi-whatsapp text-white fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold" style="color:#085041;font-size:.95rem">
                    Link Grup WA Umum
                </div>
                <div style="font-size:.78rem;color:#0F6E56">
                    Langkah 4 — muncul setelah pembayaran diverifikasi
                </div>
            </div>
            <span class="badge rounded-pill" style="background:#9FE1CB;color:#085041;font-size:.72rem">
                Semua jenjang
            </span>
        </div>

        
        <div class="card-body d-flex align-items-center gap-3 py-3">
            <div class="flex-grow-1">
                <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.05em">
                    URL Grup WhatsApp
                </div>
                <?php if(!empty($pengaturanUmum['link_wa_umum'])): ?>
                    <a href="<?php echo e($pengaturanUmum['link_wa_umum']); ?>" target="_blank" class="text-break text-success"
                        style="font-size:.85rem;word-break:break-all">
                        <?php echo e($pengaturanUmum['link_wa_umum']); ?>

                    </a>
                <?php else: ?>
                    <span class="fst-italic text-secondary" style="font-size:.85rem">
                        Belum diset — klik Edit untuk mengisi
                    </span>
                <?php endif; ?>
            </div>
            <a href="<?php echo e(url('admin/pengaturan/umum/edit')); ?>" class="btn btn-sm flex-shrink-0"
                style="border:1px solid #1D9E75;color:#0F6E56;white-space:nowrap">
                <i class="bi bi-pencil me-1"></i> Edit link
            </a>
        </div>

        
        <div class="card-footer py-2 d-flex align-items-center gap-2"
            style="background:#f8fffe;border-top:1px solid #e0f4ee;font-size:.78rem;color:#555">
            <i class="bi bi-info-circle text-info"></i>
            Link ini otomatis tampil di dashboard pendaftar TK, SD, dan SMP setelah admin memverifikasi bukti bayar.
        </div>
    </div>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $pengaturans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            
            <div class="col-md-4 mb-3">
                <div class="card h-100" style="border-top: 4px solid <?php echo e($p->is_aktif ? '#148f77' : '#adb5bd'); ?>">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary me-1"><?php echo e($p->jenjang); ?></span>
                            <span class="fw-semibold"><?php echo e($p->tahun_ajaran); ?></span>
                        </div>
                        <span class="badge <?php echo e($p->is_aktif ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e($p->is_aktif ? '🟢 Aktif' : '⚫ Nonaktif'); ?>

                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-3">
                            <tr>
                                <td class="text-muted">Buka</td>
                                <td><?php echo e($p->tanggal_buka?->format('d M Y') ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tutup</td>
                                <td><?php echo e($p->tanggal_tutup?->format('d M Y') ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Biaya</td>
                                <td>Rp <?php echo e(number_format($p->biaya_pendaftaran, 0, ',', '.')); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Link WA Grup (Lulus)</td>
                                <td>
                                    <?php if($p->link_grup_wa): ?>
                                        <a href="<?php echo e($p->link_grup_wa); ?>" target="_blank"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-whatsapp"></i> Link <?php echo e($p->jenjang); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-secondary small">Belum diset</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>

                        
                        <div class="mb-3 p-2 bg-light rounded">
                            <div class="fw-semibold small mb-1">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                Link Grup WA Jenjang (Khusus Lulus)
                            </div>
                            <?php if($p->link_grup_wa): ?>
                                <a href="<?php echo e($p->link_grup_wa); ?>" target="_blank" class="text-break small text-success"
                                    style="word-break:break-all"><?php echo e($p->link_grup_wa); ?></a>
                            <?php else: ?>
                                <span class="text-secondary small fst-italic">Belum diset — klik Edit untuk mengisi</span>
                            <?php endif; ?>
                            <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                Muncul di Langkah 8 — hanya untuk peserta lulus <?php echo e($p->jenjang); ?>

                            </div>
                        </div>

                        <?php if($p->keterangan): ?>
                            <p class="text-muted small mt-2 mb-0"><?php echo e($p->keterangan); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer bg-white border-top-0">
                        <a href="<?php echo e(route('admin.pengaturan.edit', $p)); ?>" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-pencil me-1"></i> Edit Pengaturan <?php echo e($p->jenjang); ?>

                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-warning shadow-sm">Belum ada pengaturan PPDB. Jalankan seeder atau tambah data
                    manual.</div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/pengaturan/index.blade.php ENDPATH**/ ?>