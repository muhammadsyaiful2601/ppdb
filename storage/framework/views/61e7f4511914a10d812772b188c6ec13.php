<?php $__env->startSection('title', 'Pengaturan PPDB'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan PPDB</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola konfigurasi pendaftaran, biaya, dan tautan grup WhatsApp per jenjang</p>
    </div>
</div>


<div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 mb-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"></path>
                </svg>
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-semibold text-slate-900">Link Grup WA Umum</h2>
                    <span class="bg-emerald-50 text-emerald-700 text-xs font-medium px-2.5 py-0.5 rounded-full">Semua Jenjang</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Langkah 4 — muncul setelah pembayaran diverifikasi</p>
            </div>
        </div>
    </div>

    
    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200/80 my-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0 flex-1">
            <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">URL Grup WhatsApp</p>

            <?php if(!empty($pengaturanUmum['link_wa_umum'])): ?>
                <a href="<?php echo e($pengaturanUmum['link_wa_umum']); ?>" target="_blank" rel="noopener"
                   class="mt-1 inline-flex items-center gap-1.5 text-sm text-emerald-600 hover:text-emerald-700 break-all transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                    </svg>
                    <?php echo e($pengaturanUmum['link_wa_umum']); ?>

                </a>
            <?php else: ?>
                <p class="mt-1 text-sm italic text-slate-500">Belum diset — klik Edit untuk mengisi</p>
            <?php endif; ?>
        </div>

        <a href="<?php echo e(url('admin/pengaturan/umum/edit')); ?>"
           class="inline-flex items-center justify-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-3.5 py-1.5 rounded-lg text-sm font-medium transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
            </svg>
            Edit Link
        </a>
    </div>

    <p class="text-xs text-slate-500 flex items-start gap-2">
        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        Link ini otomatis tampil di dashboard pendaftar TK, SD, dan SMP setelah admin memverifikasi bukti bayar.
    </p>

</div>


<div class="space-y-6">
    <?php $__empty_1 = true; $__currentLoopData = $pengaturans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
        $isAktif = (bool) $p->is_aktif;
    ?>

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
                    <h2 class="text-lg font-bold text-slate-900"><?php echo e($p->jenjang); ?> <?php echo e($p->tahun_ajaran); ?></h2>
                    <p class="text-xs text-slate-500 mt-0.5">Konfigurasi pendaftaran dan biaya</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold shrink-0 <?php echo e($isAktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e($isAktif ? 'bg-emerald-500' : 'bg-slate-400'); ?>"></span>
                <?php echo e($isAktif ? 'Aktif' : 'Nonaktif'); ?>

            </span>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-6">
            <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Tanggal Buka</p>
                <p class="text-sm font-semibold text-slate-900 mt-1"><?php echo e($p->tanggal_buka?->format('d M Y') ?? '-'); ?></p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Tanggal Tutup</p>
                <p class="text-sm font-semibold text-slate-900 mt-1"><?php echo e($p->tanggal_tutup?->format('d M Y') ?? '-'); ?></p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Biaya Pendaftaran</p>
                <p class="text-sm font-semibold text-slate-900 mt-1">Rp <?php echo e(number_format($p->biaya_pendaftaran, 0, ',', '.')); ?></p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Status Link WA Lulus</p>
                <p class="text-sm font-semibold mt-1 inline-flex items-center gap-1.5 <?php echo e($p->link_grup_wa ? 'text-slate-900' : 'text-slate-400'); ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($p->link_grup_wa ? 'bg-emerald-500' : 'bg-slate-300'); ?>"></span>
                    <?php echo e($p->link_grup_wa ? 'Tersedia' : 'Belum diset'); ?>

                </p>
            </div>
        </div>

        
        <div class="mx-6 mb-6 p-4 rounded-lg bg-slate-50 border border-slate-200/80">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"></path>
                    </svg>
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-900">Link Grup WA Jenjang (Khusus Lulus)</p>

                    <div class="mt-2">
                        <?php if($p->link_grup_wa): ?>
                            <a href="<?php echo e($p->link_grup_wa); ?>" target="_blank" rel="noopener"
                               class="inline-flex items-start gap-1.5 text-sm font-mono text-emerald-600 hover:text-emerald-700 break-all transition-colors">
                                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </svg>
                                <?php echo e($p->link_grup_wa); ?>

                            </a>
                        <?php else: ?>
                            <span class="text-sm italic text-slate-500">Belum diset — klik Edit untuk mengisi</span>
                        <?php endif; ?>
                    </div>

                    <p class="text-xs text-slate-500 mt-2">
                        Muncul di Langkah 8 — hanya untuk peserta lulus <?php echo e($p->jenjang); ?>

                    </p>
                </div>
            </div>
        </div>

        
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-slate-500">
                <?php echo e($p->keterangan ?: 'SPMB Tahun Ajaran ' . $p->tahun_ajaran . ' untuk jenjang ' . $p->jenjang); ?>

            </p>

            <a href="<?php echo e(route('admin.pengaturan.edit', $p)); ?>"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-xs transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Edit Pengaturan <?php echo e($p->jenjang); ?>

            </a>
        </div>

    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs py-16 px-6 text-center flex flex-col items-center justify-center">
        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
        </div>
        <h2 class="text-base font-semibold text-slate-900">Belum ada pengaturan PPDB</h2>
        <p class="text-sm text-slate-500 max-w-sm mt-1">Jalankan seeder atau tambah data pengaturan jenjang terlebih dahulu.</p>
    </div>

    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\pengaturan\index.blade.php ENDPATH**/ ?>