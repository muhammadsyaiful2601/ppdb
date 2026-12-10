
<?php $__env->startSection('title', 'Daftar Ulang'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="bg-emerald-700 px-6 py-5 text-white sm:px-8">
            <p class="text-sm font-medium text-emerald-100">Hasil seleksi</p>
            <h1 class="mt-1 text-xl font-bold sm:text-2xl">Selamat! Ananda diterima di <?php echo e($pendaftaran->jenjang); ?></h1>
            <p class="mt-1 text-sm text-emerald-100">SD IT Nurul Ummah Tigo Jangko</p>
        </div>

        <div class="p-6 sm:p-8">
            <div class="mb-6 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-xl font-bold text-slate-900">Alhamdulillah, <?php echo e($pendaftaran->nama_siswa); ?> dinyatakan lulus!</h2>
                <p class="mt-2 text-sm text-slate-500">Silakan lakukan daftar ulang untuk mengonfirmasi keikutsertaan Anda.</p>
            </div>

            <?php if($daftarUlang?->sudah_daftar_ulang): ?>
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm text-emerald-800">
                    Daftar ulang telah dikonfirmasi pada <?php echo e($daftarUlang->daftar_ulang_at->format('d F Y H:i')); ?>.
                </div>
            <?php else: ?>
                <form action="<?php echo e(route('user.daftar_ulang.konfirmasi', $pendaftaran)); ?>" method="POST" class="mb-4">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-emerald-700"
                        onclick="return confirm('Konfirmasi daftar ulang?')">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                        </svg>
                        Konfirmasi Daftar Ulang
                    </button>
                </form>
            <?php endif; ?>

            <?php if($daftarUlang?->link_grup_wa): ?>
                <div class="rounded-lg border border-emerald-200 bg-emerald-50/60 p-5 text-center">
                    <h3 class="font-semibold text-emerald-800">Bergabung ke Grup WhatsApp</h3>
                    <p class="mt-1 text-sm text-slate-600">Dapatkan informasi untuk orang tua siswa baru melalui grup resmi.</p>
                    <a href="<?php echo e($daftarUlang->link_grup_wa); ?>" target="_blank" rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center justify-center rounded-lg border border-emerald-300 bg-white px-4 py-2.5 text-sm font-medium text-emerald-700 transition-colors hover:bg-emerald-50">
                        Gabung Grup WA Orang Tua Siswa Baru
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\user\daftar_ulang\show.blade.php ENDPATH**/ ?>