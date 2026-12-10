
<?php $__env->startSection('title', 'Upload Dokumen'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Upload Dokumen Pendaftaran</h1>
            <p class="mt-1 text-sm text-slate-500">
                <?php echo e($pendaftaran->jenjang); ?> — <?php echo e($pendaftaran->nama_siswa); ?>

                <span class="ml-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">#<?php echo e($pendaftaran->nomor_pendaftaran); ?></span>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('dokumen.download-all', $pendaftaran)); ?>"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Download Semua Dokumen
            </a>
            <a href="<?php echo e(route('user.pendaftaran.index')); ?>"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <?php
        $totalWajib = $kelengkapan['total_wajib'];
        $totalSelesai = $kelengkapan['total_selesai'];
        $persen = $totalWajib > 0 ? round(($totalSelesai / $totalWajib) * 100) : 0;
    ?>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-semibold text-slate-800">Kelengkapan Dokumen Wajib</h2>
            <span class="text-sm font-semibold <?php echo e($kelengkapan['lengkap'] ? 'text-emerald-700' : 'text-amber-700'); ?>">
                <?php echo e($totalSelesai); ?> / <?php echo e($totalWajib); ?> dokumen diterima
            </span>
        </div>
        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="progressbar"
            aria-valuenow="<?php echo e($persen); ?>" aria-valuemin="0" aria-valuemax="100"
            aria-label="Kelengkapan dokumen <?php echo e($persen); ?> persen">
            <div class="h-full rounded-full transition-all <?php echo e($kelengkapan['lengkap'] ? 'bg-emerald-600' : 'bg-amber-500'); ?>"
                style="width: <?php echo e($persen); ?>%"></div>
        </div>
        <?php if($kelengkapan['lengkap']): ?>
            <div class="mt-4 flex items-start gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
                <p><strong>Semua dokumen wajib sudah diterima!</strong> Proses verifikasi berkas Anda sudah lengkap.</p>
            </div>
        <?php else: ?>
            <p class="mt-3 flex items-start gap-2 text-sm text-slate-500">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
                </svg>
                Upload semua dokumen wajib untuk melengkapi proses pendaftaran. Dokumen yang ditolak harap diupload ulang.
            </p>
        <?php endif; ?>
    </section>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <?php $__currentLoopData = $kelengkapan['detail']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisKey => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $info = $item['info'];
                $dokumen = $item['dokumen'];
                $status = $item['status'];
                $statusConfig = match($status) {
                    'diterima' => ['label' => 'Diterima', 'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-700', 'icon' => 'check'],
                    'ditolak' => ['label' => 'Ditolak — Upload Ulang', 'classes' => 'border-rose-200 bg-rose-50 text-rose-700', 'icon' => 'cross'],
                    'menunggu' => ['label' => 'Menunggu Verifikasi', 'classes' => 'border-amber-200 bg-amber-50 text-amber-700', 'icon' => 'clock'],
                    default => ['label' => 'Belum Diupload', 'classes' => 'border-slate-200 bg-slate-50 text-slate-600', 'icon' => 'upload'],
                };
                $borderColor = match($status) {
                    'diterima' => 'border-l-emerald-500',
                    'ditolak' => 'border-l-rose-500',
                    'menunggu' => 'border-l-amber-500',
                    default => 'border-l-slate-300',
                };
            ?>

            <section class="rounded-xl border border-slate-200 border-l-4 <?php echo e($borderColor); ?> bg-white p-5 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg <?php echo e($statusConfig['classes']); ?>">
                            <?php if($statusConfig['icon'] === 'check'): ?>
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                            <?php elseif($statusConfig['icon'] === 'cross'): ?>
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" /></svg>
                            <?php elseif($statusConfig['icon'] === 'clock'): ?>
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" /></svg>
                            <?php else: ?>
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" /></svg>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-semibold text-slate-900">
                                <?php echo e($info['label']); ?>

                                <?php if($info['opsional']): ?>
                                    <span class="ml-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Opsional</span>
                                <?php else: ?>
                                    <span class="ml-1 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">Wajib</span>
                                <?php endif; ?>
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500"><?php echo e($info['info']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium <?php echo e($statusConfig['classes']); ?>">
                        <?php echo e($statusConfig['label']); ?>

                    </span>
                </div>

                <?php if($dokumen): ?>
                    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <p class="break-all text-sm font-medium text-slate-800"><?php echo e($dokumen->nama_file_asli); ?></p>
                        <p class="mt-1 text-xs text-slate-500">
                            <?php echo e($dokumen->ukuranFormat()); ?> · Diupload <?php echo e($dokumen->created_at->format('d M Y, H:i')); ?>

                        </p>
                        <?php if($status === 'ditolak' && $dokumen->keterangan): ?>
                            <p class="mt-3 rounded-md border border-rose-200 bg-rose-50 p-2 text-xs text-rose-700">
                                <strong>Alasan ditolak:</strong> <?php echo e($dokumen->keterangan); ?>

                            </p>
                        <?php endif; ?>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="<?php echo e($dokumen->urlFile()); ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">
                                Preview Dokumen
                            </a>
                            <?php if($status !== 'diterima'): ?>
                                <form action="<?php echo e(route('user.dokumen.destroy', [$pendaftaran, $dokumen])); ?>" method="POST"
                                    onsubmit="return confirm('Hapus dokumen ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-3 py-1.5 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($status !== 'diterima'): ?>
                    <form action="<?php echo e(route('user.dokumen.upload', $pendaftaran)); ?>" method="POST" enctype="multipart/form-data" class="mt-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="jenis_dokumen" value="<?php echo e($jenisKey); ?>">
                        <label class="mb-1.5 block text-xs font-medium text-slate-700">
                            <?php echo e($status === 'ditolak' ? 'Upload Ulang Dokumen' : 'Pilih File'); ?>

                            <span class="font-normal text-slate-500">(JPG/PNG/PDF, maks 2MB)</span>
                        </label>
                        <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required
                            class="block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200 <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1.5 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <button type="submit"
                            class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                            <?php echo e($status === 'ditolak' ? 'Upload Ulang' : 'Upload Dokumen'); ?>

                        </button>
                    </form>
                <?php else: ?>
                    <p class="mt-4 text-center text-sm font-medium text-emerald-700">Dokumen telah diverifikasi dan diterima.</p>
                <?php endif; ?>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-6 flex flex-col justify-between gap-3 sm:flex-row">
        <a href="<?php echo e(route('user.pembayaran.show', $pendaftaran)); ?>"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Ke Pembayaran
        </a>
        <a href="<?php echo e(route('user.pendaftaran.status', $pendaftaran)); ?>"
            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
            Lihat Status
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\user\dokumen\upload.blade.php ENDPATH**/ ?>