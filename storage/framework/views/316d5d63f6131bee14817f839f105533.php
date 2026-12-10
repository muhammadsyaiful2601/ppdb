
<?php $__env->startSection('title', 'Manajemen Admin'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Akun Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola akun panitia PPDB.</p>
        </div>
        <a href="<?php echo e(route('kepala_sekolah.manajemen-admin.create')); ?>"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Tambah Admin
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama</th>
                        <th scope="col" class="px-5 py-3">Email</th>
                        <th scope="col" class="px-5 py-3">No. HP</th>
                        <th scope="col" class="px-5 py-3">Bergabung</th>
                        <th scope="col" class="px-5 py-3">Status Email</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php $__empty_1 = true; $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-semibold text-emerald-700">
                                        <?php echo e(strtoupper(substr($admin->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="font-medium text-slate-900"><?php echo e($admin->name); ?></div>
                                        <?php if($admin->id === auth()->id()): ?>
                                            <span class="text-xs text-slate-500">(Anda)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4"><?php echo e($admin->email); ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><?php echo e($admin->no_hp ?? '-'); ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><?php echo e($admin->created_at->format('d M Y')); ?></td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <?php if($admin->email_verified_at): ?>
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Terverifikasi</span>
                                <?php else: ?>
                                    <span class="inline-flex rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">Belum</span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('kepala_sekolah.manajemen-admin.edit', $admin)); ?>"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition-colors hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                                        aria-label="Edit <?php echo e($admin->name); ?>">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                        </svg>
                                    </a>
                                    <?php if($admin->id !== auth()->id()): ?>
                                        <form action="<?php echo e(route('kepala_sekolah.manajemen-admin.destroy', $admin)); ?>" method="POST"
                                            onsubmit="return confirm('Hapus akun admin <?php echo e($admin->name); ?>?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition-colors hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700"
                                                aria-label="Hapus <?php echo e($admin->name); ?>">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6" />
                                                </svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="text-sm font-medium text-slate-700">Belum ada akun admin</p>
                                <p class="mt-1 text-sm text-slate-500">Akun admin yang ditambahkan akan muncul di sini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\kepala_sekolah\manajemen_admin\index.blade.php ENDPATH**/ ?>