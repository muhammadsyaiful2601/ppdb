
<?php $__env->startSection('title', 'Detail Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $pendaftaran->load('dokumens');
        $kelengkapan = \App\Models\DokumenPendaftaran::cekKelengkapan($pendaftaran);
        $pembayaran = $pendaftaran->pembayaran;
        $hasilSeleksi = $pendaftaran->hasilSeleksi;
    ?>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Data Pendaftar</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Pendaftar: <?php echo e($pendaftaran->nama_siswa); ?></h1>
            <p class="mt-1 text-sm text-slate-500">
                <?php echo e($pendaftaran->nomor_pendaftaran); ?> <span class="mx-1 text-slate-300">·</span> <?php echo e($pendaftaran->jenjang); ?>

            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Kembali
            </a>
            <a href="<?php echo e(route('admin.pendaftaran.edit', $pendaftaran)); ?>"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Edit Data
            </a>
            <a href="<?php echo e(route('admin.pendaftaran.cetak-pdf', $pendaftaran)); ?>" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Cetak PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Data Calon Siswa</h2>
                <p class="mt-1 text-xs text-slate-500">Identitas siswa dan informasi orang tua.</p>
            </div>
            <dl class="divide-y divide-slate-100 px-5">
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">No. Pendaftaran</dt>
                    <dd class="break-all font-mono font-medium text-slate-900"><?php echo e($pendaftaran->nomor_pendaftaran); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Jenjang</dt>
                    <dd><span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><?php echo e($pendaftaran->jenjang); ?></span></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Siswa</dt>
                    <dd class="font-medium text-slate-900"><?php echo e($pendaftaran->nama_siswa); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Tanggal Lahir</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->tanggal_lahir->format('d F Y')); ?> <span class="text-slate-500">(<?php echo e($pendaftaran->umurSiswa()); ?> tahun)</span></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Tempat Lahir</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->tempat_lahir); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Asal Sekolah</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->asal_sekolah ?? '-'); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="whitespace-pre-line text-slate-800"><?php echo e($pendaftaran->alamat); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Ayah</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->nama_ayah); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Ibu</dt>
                    <dd class="text-slate-800"><?php echo e($pendaftaran->nama_ibu); ?></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">No. HP Ortu</dt>
                    <dd>
                        <a href="https://wa.me/<?php echo e($pendaftaran->no_hp_ortu); ?>?text=<?php echo e(urlencode('Assalamu\'alaikum, kami dari panitia PPDB SD IT NURUL UMMAH TIGO JANGKO menghubungi terkait pendaftaran ananda ' . $pendaftaran->nama_siswa . '.')); ?>"
                            target="_blank" rel="noopener noreferrer" class="font-medium text-emerald-700 hover:text-emerald-800">
                            <?php echo e($pendaftaran->no_hp_ortu); ?> <span class="text-xs">· Kirim WA</span>
                        </a>
                    </dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Status</dt>
                    <?php
                        $statusKelas = match($pendaftaran->status) {
                            'submitted' => 'border-sky-200 bg-sky-50 text-sky-700',
                            'review' => 'border-amber-200 bg-amber-50 text-amber-700',
                            'lulus' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                            'tidak_lulus' => 'border-rose-200 bg-rose-50 text-rose-700',
                            default => 'border-slate-200 bg-slate-50 text-slate-600',
                        };
                    ?>
                    <dd><span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($statusKelas); ?>"><?php echo e($pendaftaran->labelStatus()); ?></span></dd>
                </div>
            </dl>
        </section>

        <div class="space-y-5 xl:col-span-3">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Bukti Pembayaran</h2>
                        <p class="mt-1 text-xs text-slate-500">Informasi dan verifikasi transfer pendaftaran.</p>
                    </div>
                    <?php if($pembayaran): ?>
                        <?php
                            $paymentStatusClass = match($pembayaran->status_verifikasi) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                default => 'border-amber-200 bg-amber-50 text-amber-700',
                            };
                        ?>
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($paymentStatusClass); ?>">
                            <?php echo e(ucfirst($pembayaran->status_verifikasi)); ?>

                        </span>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <?php if($pembayaran): ?>
                        <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div><dt class="text-xs text-slate-500">Jumlah</dt><dd class="mt-0.5 font-medium text-slate-900">Rp <?php echo e(number_format($pembayaran->jumlah, 0, ',', '.')); ?></dd></div>
                            <div><dt class="text-xs text-slate-500">Tanggal</dt><dd class="mt-0.5 text-slate-800"><?php echo e($pembayaran->tanggal_bayar?->format('d F Y') ?? '-'); ?></dd></div>
                            <div><dt class="text-xs text-slate-500">Transfer ke</dt><dd class="mt-0.5 text-slate-800"><?php echo e($pembayaran->bank?->nama_bank ?? '-'); ?> (<?php echo e($pembayaran->bank?->nomor_rekening ?? '-'); ?>)</dd></div>
                            <div><dt class="text-xs text-slate-500">Bank Pengirim</dt><dd class="mt-0.5 text-slate-800"><?php echo e($pembayaran->bank_pengirim); ?> — <?php echo e($pembayaran->nama_pengirim); ?></dd></div>
                        </dl>
                        <a href="<?php echo e($pembayaran->urlBukti()); ?>" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                            Lihat Bukti
                        </a>

                        <?php if($pembayaran->status_verifikasi === 'menunggu'): ?>
                            <form action="<?php echo e(route('admin.verifikasi.pembayaran', $pembayaran)); ?>" method="POST" class="mt-4 space-y-3">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label for="keterangan-pembayaran" class="mb-1.5 block text-xs font-medium text-slate-600">Keterangan <span class="font-normal">(opsional)</span></label>
                                    <input id="keterangan-pembayaran" type="text" name="keterangan" placeholder="Tambahkan keterangan jika diperlukan"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                </div>
                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <button type="submit" name="status_verifikasi" value="diterima"
                                        class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                                        Terima Pembayaran
                                    </button>
                                    <button type="submit" name="status_verifikasi" value="ditolak"
                                        class="inline-flex flex-1 items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                        Tolak Pembayaran
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="rounded-lg bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Belum ada bukti pembayaran.</p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Verifikasi Dokumen</h2>
                        <p class="mt-1 text-xs text-slate-500">Periksa dokumen wajib dan opsional yang diunggah.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($kelengkapan['lengkap'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700'); ?>">
                            <?php echo e($kelengkapan['total_selesai']); ?>/<?php echo e($kelengkapan['total_wajib']); ?> dokumen wajib
                        </span>
                        <a href="<?php echo e(route('dokumen.download-all', $pendaftaran)); ?>"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-medium text-white transition-colors hover:bg-emerald-700">
                            Download Semua Dokumen
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $kelengkapan['detail']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisKey => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $info = $item['info'];
                            $dokumen = $item['dokumen'];
                            $status = $item['status'];
                            $documentStatusClass = match($status) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                'menunggu' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-50 text-slate-600',
                            };
                        ?>
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        <?php echo e($info['label']); ?>

                                        <?php if($info['opsional']): ?>
                                            <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Opsional</span>
                                        <?php endif; ?>
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500"><?php echo e($info['info']); ?></p>
                                </div>
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium <?php echo e($documentStatusClass); ?>">
                                    <?php echo e($status === 'diterima' ? 'Diterima' : ($status === 'ditolak' ? 'Ditolak' : ($status === 'menunggu' ? 'Menunggu' : 'Belum Upload'))); ?>

                                </span>
                            </div>

                            <?php if($dokumen): ?>
                                <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                    <p class="break-all text-sm font-medium text-slate-800"><?php echo e($dokumen->nama_file_asli); ?></p>
                                    <p class="mt-1 text-xs text-slate-500"><?php echo e($dokumen->ukuranFormat()); ?> <span class="mx-1">·</span> <?php echo e($dokumen->created_at->format('d M Y H:i')); ?></p>
                                    <a href="<?php echo e($dokumen->urlFile()); ?>" target="_blank" rel="noopener noreferrer"
                                        class="mt-3 inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">
                                        Preview Dokumen
                                    </a>
                                </div>

                                <?php if($status === 'menunggu'): ?>
                                    <form action="<?php echo e(route('admin.verifikasi.dokumen', $dokumen)); ?>" method="POST" class="mt-3 space-y-2">
                                        <?php echo csrf_field(); ?>
                                        <label for="keterangan-<?php echo e($dokumen->id); ?>" class="sr-only">Keterangan verifikasi dokumen <?php echo e($info['label']); ?></label>
                                        <input id="keterangan-<?php echo e($dokumen->id); ?>" type="text" name="keterangan" placeholder="Keterangan (opsional, diisi jika ditolak)"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                        <div class="flex flex-col gap-2 sm:flex-row">
                                            <button type="submit" name="status_verifikasi" value="diterima"
                                                class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                                                Terima Dokumen
                                            </button>
                                            <button type="submit" name="status_verifikasi" value="ditolak"
                                                class="inline-flex flex-1 items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                                Tolak Dokumen
                                            </button>
                                        </div>
                                    </form>
                                <?php elseif($status === 'ditolak' && $dokumen->keterangan): ?>
                                    <p class="mt-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                                        <span class="font-semibold">Alasan:</span> <?php echo e($dokumen->keterangan); ?>

                                    </p>
                                <?php elseif($status === 'diterima'): ?>
                                    <p class="mt-3 text-xs text-emerald-700">
                                        Diverifikasi oleh <?php echo e($dokumen->verifikator?->name ?? '-'); ?>

                                        pada <?php echo e($dokumen->verified_at?->format('d M Y H:i') ?? '-'); ?>

                                    </p>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="mt-3 text-sm italic text-slate-500">Belum ada file yang diunggah.</p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada dokumen untuk jenjang ini.</p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Hasil Seleksi & Penilaian</h2>
                    <p class="mt-1 text-xs text-slate-500">Nilai dan keputusan akan disimpan ke hasil seleksi pendaftar.</p>
                </div>
                <form action="<?php echo e($hasilSeleksi ? route('admin.hasil_seleksi.update', $hasilSeleksi) : route('admin.hasil_seleksi.store', $pendaftaran)); ?>"
                    method="POST" class="space-y-4 p-5">
                    <?php echo csrf_field(); ?>
                    <?php if($hasilSeleksi): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nilai_kuis" class="mb-1.5 block text-sm font-medium text-slate-700">Nilai Tes</label>
                            <input id="nilai_kuis" type="number" name="nilai_kuis" min="0" max="100" step="0.5"
                                value="<?php echo e(old('nilai_kuis', $hasilSeleksi?->nilai_kuis)); ?>"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="nilai_wawancara" class="mb-1.5 block text-sm font-medium text-slate-700">Nilai Wawancara</label>
                            <input id="nilai_wawancara" type="number" name="nilai_wawancara" min="0" max="100" step="0.5"
                                value="<?php echo e(old('nilai_wawancara', $hasilSeleksi?->nilai_wawancara)); ?>"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                    </div>

                    <?php if($hasilSeleksi?->nilai_akhir): ?>
                        <p class="rounded-lg border border-sky-200 bg-sky-50 px-3.5 py-2.5 text-sm text-sky-800">
                            Nilai akhir: <strong><?php echo e($hasilSeleksi->nilai_akhir); ?></strong>
                        </p>
                    <?php endif; ?>

                    <div>
                        <label for="keputusan" class="mb-1.5 block text-sm font-medium text-slate-700">Keputusan Seleksi <span class="text-rose-600">*</span></label>
                        <select id="keputusan" name="keputusan" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">-- Pilih Keputusan --</option>
                            <option value="lulus" <?php echo e(old('keputusan', $hasilSeleksi?->keputusan) === 'lulus' ? 'selected' : ''); ?>>Lulus</option>
                            <option value="tidak_lulus" <?php echo e(old('keputusan', $hasilSeleksi?->keputusan) === 'tidak_lulus' ? 'selected' : ''); ?>>Tidak Lulus</option>
                        </select>
                    </div>
                    <div>
                        <label for="catatan" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?php echo e(old('catatan', $hasilSeleksi?->catatan)); ?></textarea>
                    </div>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                        <?php echo e($hasilSeleksi ? 'Perbarui Hasil Seleksi' : 'Simpan Hasil Seleksi & Kirim Notifikasi'); ?>

                    </button>
                </form>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Kirim Notifikasi ke User</h2>
                    <p class="mt-1 text-xs text-slate-500">Kirim pesan tambahan terkait pendaftaran ini.</p>
                </div>
                <a href="<?php echo e(route('admin.notifikasi.create', $pendaftaran)); ?>"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                    Kirim Notifikasi Manual
                </a>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\pendaftaran\show.blade.php ENDPATH**/ ?>