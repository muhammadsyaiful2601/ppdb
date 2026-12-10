<?php $__env->startSection('title', 'Pengaturan Bank'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Bank &amp; Rekening</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola akun rekening resmi tujuan transfer biaya pendaftaran PPDB</p>
    </div>

    <button type="button" data-modal-open="modalTambahBank"
            class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2.5 rounded-lg text-sm shadow-xs transition-colors shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Bank
    </button>
</div>


<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap" style="width: 90px;">Urutan</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Nama Bank</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Nomor Rekening</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Atas Nama</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50/80 transition-colors">

                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-md text-xs">
                            #<?php echo e($b->urutan); ?>

                        </span>
                    </td>

                    
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <?php if($b->logo): ?>
                            <img src="<?php echo e(asset('storage/' . $b->logo)); ?>" alt="Logo <?php echo e($b->nama_bank); ?>"
                                 class="w-9 h-9 rounded-lg object-contain bg-white border border-slate-200 p-1 shrink-0">
                            <?php endif; ?>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-900"><?php echo e($b->nama_bank); ?></div>
                                <?php if($b->keterangan): ?>
                                <div class="text-xs text-slate-500 mt-0.5"><?php echo e($b->keterangan); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>

                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-mono font-medium text-slate-800"><?php echo e($b->nomor_rekening); ?></span>
                    </td>

                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-slate-700"><?php echo e($b->atas_nama); ?></span>
                    </td>

                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($b->is_aktif): ?>
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </td>

                    
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button" data-modal-open="modalEditBank<?php echo e($b->id); ?>"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Edit
                            </button>

                            <form action="<?php echo e(route('admin.bank.destroy', $b)); ?>" method="POST" class="inline-flex"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus rekening bank ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M3 21h18"></path>
                            <path d="M4 10h16"></path>
                            <path d="M5 21V10l7-6 7 6v11"></path>
                            <path d="M9 21v-6h6v6"></path>
                        </svg>
                        <p class="text-sm font-semibold text-slate-900">Belum ada akun bank resmi yang didaftarkan</p>
                        <p class="text-xs text-slate-500 mt-1">Tambahkan rekening tujuan transfer agar pendaftar dapat melakukan pembayaran.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div id="modalEditBank<?php echo e($b->id); ?>" data-modal
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4"
     role="dialog" aria-modal="true" aria-labelledby="modalEditBankTitle<?php echo e($b->id); ?>">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 max-h-[calc(100vh-2rem)] overflow-y-auto">

        <div class="flex items-start justify-between gap-3 mb-5">
            <div class="min-w-0">
                <h2 id="modalEditBankTitle<?php echo e($b->id); ?>" class="text-lg font-semibold text-slate-900">Ubah Informasi Rekening</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui detail rekening <?php echo e($b->nama_bank); ?>.</p>
            </div>
            <button type="button" data-modal-close="modalEditBank<?php echo e($b->id); ?>"
                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors shrink-0"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="<?php echo e(route('admin.bank.update', $b->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label for="nama_bank_edit_<?php echo e($b->id); ?>" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Bank / Penyedia E-Wallet</label>
                <input type="text" id="nama_bank_edit_<?php echo e($b->id); ?>" name="nama_bank" value="<?php echo e($b->nama_bank); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Logo Bank / E-Wallet (Opsional)</label>

                <?php if($b->logo): ?>
                <div class="flex items-center gap-2 mb-2">
                    <img src="<?php echo e(asset('storage/' . $b->logo)); ?>" alt="Logo <?php echo e($b->nama_bank); ?>"
                         class="w-8 h-8 rounded-lg object-contain bg-white border border-slate-200 p-1">
                    <span class="text-xs text-slate-500">Logo saat ini</span>
                </div>
                <?php endif; ?>

                <label for="logo_edit_<?php echo e($b->id); ?>"
                       class="flex flex-col items-center justify-center w-full px-4 py-5 border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors text-center">
                    <svg class="w-6 h-6 text-slate-400 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <span class="text-sm font-medium text-slate-600" data-file-name>Klik untuk memilih logo</span>
                    <span class="text-xs text-slate-500 mt-0.5">PNG, JPG, JPEG, SVG</span>
                    <input type="file" id="logo_edit_<?php echo e($b->id); ?>" name="logo" accept="image/*" class="sr-only" data-file-input>
                </label>
                <p class="text-xs text-slate-500 mt-1">Ukuran maksimal 1MB. Kosongkan jika tidak ingin mengubah logo saat ini.</p>
            </div>

            <div>
                <label for="nomor_rekening_edit_<?php echo e($b->id); ?>" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Rekening</label>
                <input type="text" id="nomor_rekening_edit_<?php echo e($b->id); ?>" name="nomor_rekening" value="<?php echo e($b->nomor_rekening); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label for="atas_nama_edit_<?php echo e($b->id); ?>" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Pemilik (Atas Nama)</label>
                <input type="text" id="atas_nama_edit_<?php echo e($b->id); ?>" name="atas_nama" value="<?php echo e($b->atas_nama); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label for="keterangan_edit_<?php echo e($b->id); ?>" class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan Transfer (Opsional)</label>
                <textarea id="keterangan_edit_<?php echo e($b->id); ?>" name="keterangan" rows="2"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition"><?php echo e($b->keterangan); ?></textarea>
            </div>

            <div>
                <span class="block text-sm font-medium text-slate-700 mb-1.5">Status Rekening</span>
                <label for="switchAktif<?php echo e($b->id); ?>" class="inline-flex items-center gap-3 cursor-pointer">
                    <span class="relative inline-flex items-center shrink-0">
                        <input type="hidden" name="is_aktif" value="0">
                        <input type="checkbox" id="switchAktif<?php echo e($b->id); ?>" name="is_aktif" value="1"
                               class="peer sr-only" <?php echo e($b->is_aktif ? 'checked' : ''); ?>>
                        <span class="w-11 h-6 rounded-full bg-slate-200 peer-checked:bg-emerald-500 transition-colors"></span>
                        <span class="absolute left-0.5 top-0.5 w-5 h-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></span>
                    </span>
                    <span class="text-sm text-slate-600">Aktifkan Rekening (Tampilkan ke User)</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4 mt-6">
                <button type="button" data-modal-close="modalEditBank<?php echo e($b->id); ?>"
                        class="border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-xs transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<div id="modalTambahBank" data-modal
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4"
     role="dialog" aria-modal="true" aria-labelledby="modalTambahBankTitle">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 max-h-[calc(100vh-2rem)] overflow-y-auto">

        <div class="flex items-start justify-between gap-3 mb-5">
            <div class="min-w-0">
                <h2 id="modalTambahBankTitle" class="text-lg font-semibold text-slate-900">Tambah Rekening Bank Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi informasi rekening tujuan transfer PPDB.</p>
            </div>
            <button type="button" data-modal-close="modalTambahBank"
                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors shrink-0"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form action="<?php echo e(route('admin.bank.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="nama_bank_tambah" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Bank / Penyedia E-Wallet</label>
                <input type="text" id="nama_bank_tambah" name="nama_bank" placeholder="Contoh: Bank BRI, Bank Syariah Indonesia (BSI)" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Logo Bank / E-Wallet</label>
                <label for="logo_tambah"
                       class="flex flex-col items-center justify-center w-full px-4 py-5 border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors text-center">
                    <svg class="w-6 h-6 text-slate-400 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    <span class="text-sm font-medium text-slate-600" data-file-name>Klik untuk memilih logo</span>
                    <span class="text-xs text-slate-500 mt-0.5">PNG, JPG, JPEG, SVG</span>
                    <input type="file" id="logo_tambah" name="logo" accept="image/*" class="sr-only" data-file-input>
                </label>
                <p class="text-xs text-slate-500 mt-1">Ukuran maksimal 1MB.</p>
            </div>

            <div>
                <label for="nomor_rekening_tambah" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Rekening / No. Virtual Account</label>
                <input type="text" id="nomor_rekening_tambah" name="nomor_rekening" placeholder="Contoh: 1234-5678-9012-345" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label for="atas_nama_tambah" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Pemilik Rekening (Atas Nama)</label>
                <input type="text" id="atas_nama_tambah" name="atas_nama" placeholder="Contoh: Yayasan SD IT Nurul Ummah Tigo Jangko" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <div>
                <label for="keterangan_tambah" class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan / Instruksi Tambahan (Opsional)</label>
                <textarea id="keterangan_tambah" name="keterangan" rows="2" placeholder="Contoh: Transfer via ATM, Mobile Banking, atau Internet Banking"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4 mt-6">
                <button type="button" data-modal-close="modalTambahBank"
                        class="border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-xs transition-colors">
                    Simpan Rekening
                </button>
            </div>
        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        if (!document.querySelector('[data-modal]:not(.hidden)')) {
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.querySelectorAll('[data-modal-open]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            openModal(trigger.getAttribute('data-modal-open'));
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            closeModal(trigger.getAttribute('data-modal-close'));
        });
    });

    document.querySelectorAll('[data-modal]').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        const openModalEl = document.querySelector('[data-modal]:not(.hidden)');
        if (openModalEl) {
            closeModal(openModalEl.id);
        }
    });

    document.querySelectorAll('[data-file-input]').forEach(function (input) {
        input.addEventListener('change', function () {
            const label = input.closest('label');
            const nameEl = label ? label.querySelector('[data-file-name]') : null;

            if (nameEl) {
                nameEl.textContent = input.files && input.files.length
                    ? input.files[0].name
                    : 'Klik untuk memilih logo';
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\bank\index.blade.php ENDPATH**/ ?>