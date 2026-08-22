<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">👋 Selamat Datang, <?php echo e(auth()->user()->name); ?>!</h4>
            <small class="text-muted">Dashboard PPDB SD IT NURUL UMMAH TIGO JANGKO</small>
        </div>
        <a href="<?php echo e(route('user.pendaftaran.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Daftar Sekarang
        </a>
    </div>

    
    <?php if($notifikasiTerbaru->count() > 0 && $notifTidakTerbaca > 0): ?>
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="bi bi-bell-fill me-2"></i>
            Anda memiliki <strong class="mx-1"><?php echo e($notifTidakTerbaca); ?></strong> notifikasi baru.
            <a href="<?php echo e(route('user.notifikasi.index')); ?>" class="ms-2 btn btn-sm btn-warning">Lihat</a>
        </div>
    <?php endif; ?>

    
    <?php if($pendaftarans->isEmpty()): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-plus" style="font-size:3rem;color:#ccc"></i>
                <h5 class="mt-3 text-muted">Belum Ada Pendaftaran</h5>
                <p class="text-muted">Klik tombol "Daftar Sekarang" untuk memulai proses pendaftaran.</p>
                <a href="<?php echo e(route('user.pendaftaran.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Mulai Pendaftaran
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pdft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            // ── Ambil link WA ──
            $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
            $linkWaJenjang = \App\Models\PengaturanSpmb::where('jenjang', $pdft->jenjang)
                ->value('link_grup_wa');

            // ── Status tiap langkah ──
            $s2_done  = $pdft->pembayaran?->status_verifikasi === 'diterima';
            $s5_lulus = $pdft->status === 'lulus';
        ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-light text-dark me-2"><?php echo e($pdft->jenjang); ?></span>
                        <strong><?php echo e($pdft->nama_siswa); ?></strong>
                        <small class="ms-2 opacity-75">#<?php echo e($pdft->nomor_pendaftaran); ?></small>
                    </div>
                    <span class="badge" style="
                        padding: 6px 14px;
                        border-radius: 50px;
                        font-weight: 500;
                        font-size: 0.75rem;
                        <?php if($pdft->status === 'draft'): ?>
                            background: #fff5f5; color: #38a169; border: 1px solid #107f13;
                        <?php elseif($pdft->status === 'submitted' || $pdft->status === 'review'): ?>
                            background: #f0fff4; color: #38a169; border: 1px solid #9ae6b4;
                        <?php elseif($pdft->status === 'lulus'): ?>
                            background: #e6fffa; color: #2c7a7b; border: 1px solid #b2f5ea;
                        <?php else: ?>
                            background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0;
                        <?php endif; ?>
                    ">
                        <?php echo e($pdft->labelStatus()); ?>

                    </span>
                </div>

                <div class="card-body">
                    
                    <div class="row text-center mb-3">
                        <?php
                            $steps = [
                                ['icon' => 'file-text',      'label' => 'Formulir',   'done' => $pdft->status !== 'draft'],
                                ['icon' => 'credit-card',    'label' => 'Pembayaran', 'done' => $pdft->pembayaran?->status_verifikasi === 'diterima'],
                            ];
                            $steps[] = ['icon' => 'trophy', 'label' => 'Hasil', 'done' => in_array($pdft->status, ['lulus','tidak_lulus'])];
                        ?>

                        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                    style="width:40px;height:40px;
                                           background:<?php echo e($step['done'] ? '#1a6b3a' : '#e9ecef'); ?>;
                                           color:<?php echo e($step['done'] ? '#fff' : '#6c757d'); ?>">
                                    <i class="bi bi-<?php echo e($step['icon']); ?>"></i>
                                </div>
                                <div style="font-size:.75rem;color:<?php echo e($step['done'] ? '#1a6b3a' : '#6c757d'); ?>">
                                    <?php echo e($step['label']); ?>

                                    <?php if($step['done']): ?><i class="bi bi-check-circle-fill"></i><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    

                    
                    <?php if($s2_done && $linkWaUmum): ?>
                    <div class="mb-2">
                        <a href="<?php echo e($linkWaUmum); ?>" target="_blank"
                           class="btn btn-sm w-100"
                           style="background:#25D366;color:#fff;border:none;
                                  border-radius:8px;padding:8px 16px;
                                  font-weight:600;font-size:.85rem;
                                  display:flex;align-items:center;justify-content:center;gap:7px">
                            <i class="bi bi-whatsapp" style="font-size:1rem"></i>
                            Gabung Grup WA Informasi PPDB
                            <span style="opacity:.75;font-size:.75rem;font-weight:400">(Semua Jenjang)</span>
                        </a>
                    </div>
                    <?php endif; ?>

                    
                    <?php if($s5_lulus && $linkWaJenjang): ?>
                    <div class="mb-2">
                        <a href="<?php echo e($linkWaJenjang); ?>" target="_blank"
                           class="btn btn-sm w-100"
                           style="background:#128C7E;color:#fff;border:none;
                                  border-radius:8px;padding:8px 16px;
                                  font-weight:600;font-size:.85rem;
                                  display:flex;align-items:center;justify-content:center;gap:7px">
                            <i class="bi bi-whatsapp" style="font-size:1rem"></i>
                            Gabung Grup WA <?php echo e($pdft->jenjang); ?>

                            <span style="opacity:.75;font-size:.75rem;font-weight:400">(Khusus Peserta Lulus)</span>
                        </a>
                    </div>
                    <?php endif; ?>

                    
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <?php if($pdft->status === 'draft'): ?>
                            <a href="<?php echo e(route('user.pendaftaran.edit', $pdft)); ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i> Edit Formulir
                            </a>
                            <form action="<?php echo e(route('user.pendaftaran.submit', $pdft)); ?>"
                                  method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-success"
                                    onclick="return confirm('Kirim pendaftaran? Data tidak bisa diubah setelah dikirim.')">
                                    <i class="bi bi-send me-1"></i> Kirim Pendaftaran
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if(in_array($pdft->status, ['submitted','review','lulus','tidak_lulus'])): ?>
                            <a href="<?php echo e(route('user.dokumen.show', $pdft)); ?>"
                               class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-folder me-1"></i> Dokumen
                            </a>
                            <a href="<?php echo e(route('user.pembayaran.show', $pdft)); ?>"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-credit-card me-1"></i> Bukti Pembayaran
                            </a>
                        <?php endif; ?>

                        <?php if(in_array($pdft->status, ['submitted','review','lulus','tidak_lulus'])): ?>
                            <a href="<?php echo e(route('user.pendaftaran.status', $pdft)); ?>"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-info-circle me-1"></i> Lihat Status
                            </a>
                        <?php endif; ?>

                        <?php if($pdft->status === 'lulus'): ?>
                            <a href="<?php echo e(route('user.daftar_ulang.show', $pdft)); ?>"
                               class="btn btn-sm btn-success">
                                <i class="bi bi-star me-1"></i> Daftar Ulang
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card-footer bg-transparent">
                    <div class="d-flex flex-wrap gap-3">
                        <small class="text-muted">
                            <i class="bi bi-credit-card me-1"></i> Pembayaran:
                            <?php if($pdft->pembayaran): ?>
                                <?php if($pdft->pembayaran->status_verifikasi === 'diterima'): ?>
                                    <span class="text-success">Diterima ✓</span>
                                <?php elseif($pdft->pembayaran->status_verifikasi === 'ditolak'): ?>
                                    <span class="text-danger">Ditolak ✗</span>
                                <?php else: ?>
                                    <span class="text-warning">Menunggu Verifikasi</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-secondary">Belum Upload</span>
                            <?php endif; ?>
                        </small>

                        
                        <?php if($s2_done): ?>
                        <small>
                            <i class="bi bi-whatsapp" style="color:#25D366"></i>
                            Grup WA Umum:
                            <?php if($linkWaUmum): ?>
                                <a href="<?php echo e($linkWaUmum); ?>" target="_blank"
                                   style="color:#25D366;font-weight:600;text-decoration:none">
                                    Bergabung →
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Belum tersedia</span>
                            <?php endif; ?>
                        </small>
                        <?php endif; ?>

                        <?php if($s5_lulus): ?>
                        <small>
                            <i class="bi bi-whatsapp" style="color:#128C7E"></i>
                            Grup WA <?php echo e($pdft->jenjang); ?>:
                            <?php if($linkWaJenjang): ?>
                                <a href="<?php echo e($linkWaJenjang); ?>" target="_blank"
                                   style="color:#128C7E;font-weight:600;text-decoration:none">
                                    Bergabung →
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Belum tersedia</span>
                            <?php endif; ?>
                        </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/user/dashboard.blade.php ENDPATH**/ ?>