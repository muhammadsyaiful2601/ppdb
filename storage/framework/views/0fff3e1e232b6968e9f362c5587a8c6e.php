
<?php $__env->startSection('title', 'Kirim Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>"
                class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition-colors hover:text-emerald-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Detail Pendaftar
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kirim Notifikasi</h1>
            <p class="mt-1 text-sm text-slate-500">Kepada: <?php echo e($pendaftaran->user->name); ?> — <?php echo e($pendaftaran->nama_siswa); ?></p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <form action="<?php echo e(route('admin.notifikasi.store', $pendaftaran)); ?>" method="POST" class="space-y-5 p-6">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="tipe" class="mb-1.5 block text-sm font-medium text-slate-700">Tipe Notifikasi</label>
                    <select id="tipe" name="tipe" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        <option value="info">Info Umum</option>
                        <option value="pembayaran">Pembayaran</option>
                        <option value="hasil_seleksi">Hasil Seleksi</option>
                        <option value="daftar_ulang">Daftar Ulang</option>
                        <option value="umum">Pengumuman</option>
                    </select>
                </div>
                <div>
                    <label for="judul" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Notifikasi</label>
                    <input id="judul" type="text" name="judul" placeholder="Judul singkat..." required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label for="pesan" class="mb-1.5 block text-sm font-medium text-slate-700">Isi Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan yang akan dilihat user..." required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"></textarea>
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="<?php echo e(route('admin.pendaftaran.show', $pendaftaran)); ?>"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13" />
                        </svg>
                        Kirim Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\notifikasi\create.blade.php ENDPATH**/ ?>