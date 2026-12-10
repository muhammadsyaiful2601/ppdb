
<?php $__env->startSection('title', 'Data Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Kepala Sekolah</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Pendaftar PPDB</h1>
            <p class="mt-1 text-sm text-slate-500">Tampilan monitoring — Kepala Sekolah</p>
        </div>
        <a href="<?php echo e(route('kepala_sekolah.export', request()->query())); ?>"
            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
            Export Excel
        </a>
    </div>

    <aside class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm leading-relaxed text-emerald-800">
        <strong>Mode Monitoring:</strong> Anda hanya dapat melihat dan mengunduh data. Untuk verifikasi atau perubahan data, hubungi panitia PPDB.
    </aside>

    <section class="mb-5 rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <form method="GET" class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 xl:grid-cols-6">
            <div class="sm:col-span-2 xl:col-span-2">
                <label for="search" class="mb-1.5 block text-sm font-medium text-slate-700">Cari Nama / No. Pendaftaran</label>
                <input id="search" type="text" name="search" value="<?php echo e(request('search')); ?>"
                    placeholder="Ketik nama atau nomor..."
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div>
                <label for="jenjang" class="mb-1.5 block text-sm font-medium text-slate-700">Jenjang</label>
                <select id="jenjang" name="jenjang"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Semua Jenjang</option>
                    <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($j); ?>" <?php echo e(request('jenjang') === $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['draft'=>'Draft','submitted'=>'Terkirim','lulus'=>'Lulus','tidak_lulus'=>'Tidak Lulus']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($v); ?>" <?php echo e(request('status') === $v ? 'selected' : ''); ?>><?php echo e($l); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Filter
            </button>
            <a href="<?php echo e(route('kepala_sekolah.pendaftar')); ?>"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Reset
            </a>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-semibold text-slate-900">Daftar Pendaftar</h2>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><?php echo e($pendaftarans->total()); ?> data</span>
            </div>
            <p class="text-xs text-slate-500">
                <?php if(request('jenjang') || request('status') || request('search')): ?>
                    Hasil filter
                <?php else: ?>
                    Semua pendaftar
                <?php endif; ?>
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">No. Pendaftaran</th>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Orang Tua / WA</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php $__empty_1 = true; $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pdft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $paymentClass = match($pdft->pembayaran?->status_verifikasi) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                'menunggu' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-50 text-slate-600',
                            };
                            $paymentLabel = match($pdft->pembayaran?->status_verifikasi) {
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                                'menunggu' => 'Menunggu',
                                default => 'Belum upload',
                            };
                            $statusClass = match($pdft->status) {
                                'submitted' => 'border-sky-200 bg-sky-50 text-sky-700',
                                'lulus' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'tidak_lulus' => 'border-rose-200 bg-rose-50 text-rose-700',
                                default => 'border-slate-200 bg-slate-50 text-slate-600',
                            };
                            $statusLabel = ['draft'=>'Draft','submitted'=>'Terkirim','lulus'=>'Lulus','tidak_lulus'=>'Tidak Lulus'][$pdft->status] ?? ucfirst($pdft->status);
                        ?>
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-4 py-3 text-slate-500"><?php echo e($pendaftarans->firstItem() + $loop->index); ?></td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-semibold text-emerald-700"><?php echo e($pdft->nomor_pendaftaran); ?></span>
                                <p class="mt-1 text-xs text-slate-500"><?php echo e($pdft->created_at->format('d M Y')); ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900"><?php echo e($pdft->nama_siswa); ?></p>
                                <p class="mt-1 text-xs text-slate-500"><?php echo e($pdft->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?> · <?php echo e($pdft->tanggal_lahir?->format('d/m/Y')); ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><?php echo e($pdft->jenjang); ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-slate-800"><?php echo e($pdft->user->name ?? '-'); ?></p>
                                <p class="mt-1 text-xs text-slate-500"><?php echo e($pdft->no_hp_ortu); ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($paymentClass); ?>"><?php echo e($paymentLabel); ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex whitespace-nowrap rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <p class="font-medium text-slate-700">Tidak ada data yang cocok dengan filter.</p>
                                <p class="mt-1 text-sm text-slate-500">Ubah kata kunci atau reset filter.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($pendaftarans->hasPages()): ?>
            <div class="border-t border-slate-100 bg-slate-50 px-5 py-3">
                <?php echo e($pendaftarans->links()); ?>

            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\kepala_sekolah\data_pendaftar.blade.php ENDPATH**/ ?>