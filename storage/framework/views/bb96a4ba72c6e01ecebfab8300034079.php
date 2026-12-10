<?php $__env->startSection('title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="flex justify-between items-center mb-6">
        <div class="min-w-0">
            <h2 class="text-2xl font-bold text-slate-900">Notifikasi</h2>
            <p class="text-sm text-slate-500 mt-1">
                Pemberitahuan penting dan pembaruan status pendaftaran dari panitia PPDB
            </p>
        </div>
        <?php if($notifikasis->total() > 0): ?>
            <form action="<?php echo e(route('user.notifikasi.baca', 'all')); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-3.5 py-2 rounded-lg text-xs font-medium transition shadow-xs">
                    Tandai semua dibaca
                </button>
            </form>
        <?php endif; ?>
    </div>

    
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

        
        <?php if($notifikasis->isEmpty()): ?>
            <div class="py-20 px-6 text-center flex flex-col items-center justify-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">Belum Ada Notifikasi</h3>
                <p class="text-sm text-slate-500 max-w-sm mt-1">
                    Notifikasi dan informasi terbaru dari panitia PPDB akan muncul secara otomatis di sini.
                </p>
            </div>

        <?php else: ?>
            
            <div class="divide-y divide-slate-100">
                <?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 <?php echo e(!$notif->sudah_dibaca ? 'bg-emerald-50/40' : 'bg-white hover:bg-slate-50/80'); ?> transition-colors duration-200">
                    <div class="flex items-start gap-4">
                        
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <?php switch($notif->tipe):
                                case ('pembayaran'): ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                        <path d="M2 10h20"></path>
                                    </svg>
                                    <?php break; ?>
                                <?php case ('hasil_seleksi'): ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                    <?php break; ?>
                                <?php case ('daftar_ulang'): ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <path d="M14 2v6h6"></path>
                                    </svg>
                                    <?php break; ?>
                                <?php default: ?>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M9 12l2 2 4-4"></path>
                                    </svg>
                                    <?php break; ?>
                            <?php endswitch; ?>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-1.5">
                                    <?php if(!$notif->sudah_dibaca): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-tighter bg-emerald-100 text-emerald-800">
                                            Baru
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-sm font-semibold text-slate-900 leading-tight">
                                        <?php echo e($notif->judul); ?>

                                    </span>
                                </div>
                                <?php if(!$notif->sudah_dibaca): ?>
                                    <div class="w-2 h-2 rounded-full bg-emerald-500 shrink-0 mt-0.5"></div>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-slate-600 mt-0.5 leading-relaxed">
                                <?php echo e($notif->pesan); ?>

                            </p>
                            <div class="mt-1.5 flex items-center gap-2 text-xs text-slate-400">
                                <span><?php echo e($notif->created_at->format('d M Y H:i')); ?></span>
                            </div>
                    
                    <div class="mt-3 pt-3 border-t border-slate-100/50 flex flex-wrap items-center gap-2">
                        <?php if($notif->pendaftaran): ?>
                            <a href="<?php echo e(route('user.pendaftaran.status', $notif->pendaftaran)); ?>"
                               class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600 hover:text-emerald-700 hover:underline transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                                Lihat Pendaftaran
                            </a>
                        <?php endif; ?>
                        <?php if(!$notif->sudah_dibaca): ?>
                            <form action="<?php echo e(route('user.notifikasi.baca', $notif)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-medium px-3 py-1.5 rounded-lg transition shadow-xs">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    Tandai Dibaca
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Dibaca <?php echo e($notif->dibaca_at?->diffForHumans()); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
            
            <?php if($notifikasis->hasPages()): ?>
            <div class="border-t border-slate-100 bg-white px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-700"><?php echo e($notifikasis->firstItem()); ?></span>
                    &ndash;
                    <span class="font-semibold text-slate-700"><?php echo e($notifikasis->lastItem()); ?></span>
                    dari
                    <span class="font-semibold text-slate-700"><?php echo e($notifikasis->total()); ?></span>
                    notifikasi
                </p>
                <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
                    <?php if($notifikasis->onFirstPage()): ?>
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed" aria-disabled="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </span>
                    <?php else: ?>
                        <a href="<?php echo e($notifikasis->previousPageUrl()); ?>" rel="prev"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                           aria-label="Halaman sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php $__currentLoopData = $notifikasis->getUrlRange(max(1, $notifikasis->currentPage() - 2), min($notifikasis->lastPage(), $notifikasis->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $notifikasis->currentPage()): ?>
                            <span class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg bg-emerald-600 border border-emerald-600 text-white text-sm font-semibold"
                                  aria-current="page"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>"
                               class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">
                                <?php echo e($page); ?>

                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($notifikasis->hasMorePages()): ?>
                        <a href="<?php echo e($notifikasis->nextPageUrl()); ?>" rel="next"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                           aria-label="Halaman berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    <?php else: ?>
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed" aria-disabled="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </span>
                    <?php endif; ?>
                </nav>
            </div>
            <?php endif; ?>
    <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\user\notifikasi\index.blade.php ENDPATH**/ ?>