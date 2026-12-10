<?php $__env->startSection('title', 'Pendaftaran Saya'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold text-slate-900">Pendaftaran Saya</h1>
            <p class="text-sm text-slate-500 mt-1">
                Ikuti setiap langkah pendaftaran secara berurutan hingga selesai
            </p>
        </div>

        <?php if($pendaftarans->isEmpty() || $pendaftarans->count() < 3): ?>
            <a href="<?php echo e(route('user.pendaftaran.create')); ?>"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2.5 rounded-lg text-sm shadow-xs transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Tambah Pendaftaran
            </a>
        <?php endif; ?>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pdft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            // ── Status tiap langkah ──
            $s1_done  = $pdft->status !== 'draft';
            $s2_done  = $pdft->pembayaran?->status_verifikasi === 'diterima';
            $s2_wait  = $pdft->pembayaran?->status_verifikasi === 'menunggu';
            $s2_tolak = $pdft->pembayaran?->status_verifikasi === 'ditolak';
            $s5_done  = in_array($pdft->status, ['lulus', 'tidak_lulus']);
            $s5_lulus = $pdft->status === 'lulus';

            // ── Kelengkapan berkas (hanya dokumen wajib yang sudah diterima) ──
            $dokInfo    = \App\Models\DokumenPendaftaran::cekKelengkapan($pdft);
            $dokLengkap = $dokInfo['lengkap'];

            // ── Daftar ulang ──
            $daftarUlangSelesai = (bool) $pdft->daftarUlang?->sudah_daftar_ulang;

            // ── Badge status saat ini ──
            $statusBadge = match ($pdft->status) {
                'draft'       => ['label' => 'Draft', 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                'submitted'   => ['label' => 'Terkirim', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
                'review'      => ['label' => 'Sedang Diverifikasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'lulus'       => ['label' => 'Lulus', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                'tidak_lulus' => ['label' => 'Tidak Lulus', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                default       => ['label' => ucfirst($pdft->status), 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
            };

            // ── Tentukan langkah aktif (logika lama dipertahankan) ──
            if (!$s1_done) {
                $langkahAktif = 1;
            } elseif (!$s2_done) {
                $langkahAktif = 2;
            } elseif (!$s5_done) {
                $langkahAktif = 3;
            } else {
                $langkahAktif = 4;
            }

            // ── 8 tahapan PPDB ──
            $stepStates = [
                $s1_done ? 'done' : 'active',                                              // 1. Formulir
                $s1_done ? 'done' : 'pending',                                             // 2. Unggah berkas
                ($dokLengkap || $s5_done) ? 'done' : ($s1_done ? 'waiting' : 'pending'),                 // 3. Verifikasi berkas
                $s2_done ? 'done' : ($s2_tolak ? 'issue' : ($s2_wait ? 'waiting' : ($s1_done ? 'active' : 'pending'))), // 4. Pembayaran
                $s2_done ? 'done' : ($s2_tolak ? 'issue' : ($s2_wait ? 'waiting' : 'pending')), // 5. Verifikasi pembayaran
                in_array($pdft->status, ['review', 'lulus', 'tidak_lulus']) ? 'done'
                    : (($s2_done && $pdft->status === 'submitted') ? 'active' : 'pending'),// 6. Seleksi
                $s5_done ? 'done' : ($pdft->status === 'review' ? 'active' : 'pending'),   // 7. Pengumuman
                $daftarUlangSelesai ? 'done' : ($s5_lulus ? 'active' : 'pending'),          // 8. Daftar ulang
            ];

            $stepNotes = [
                $s1_done ? 'Terkirim' : 'Belum dikirim',
                $s1_done ? 'Lengkap' : 'Belum lengkap',
                ($dokLengkap || $s5_done) ? 'Terverifikasi' : ($s1_done ? 'Menunggu verifikasi' : 'Menunggu'),
                $s2_done ? 'Diterima' : ($s2_tolak ? 'Ditolak' : ($s2_wait ? 'Menunggu' : ($s1_done ? 'Belum upload' : 'Terkunci'))),
                $s2_done ? 'Diterima' : ($s2_tolak ? 'Ditolak' : ($s2_wait ? 'Menunggu' : 'Belum ada')),
                in_array($pdft->status, ['review', 'lulus', 'tidak_lulus']) ? 'Selesai' : (($s2_done && $pdft->status === 'submitted') ? 'Sedang berjalan' : 'Menunggu'),
                $s5_done ? 'Sudah diumumkan' : ($pdft->status === 'review' ? 'Menunggu hasil' : 'Belum tersedia'),
                $daftarUlangSelesai ? 'Selesai' : ($s5_lulus ? 'Belum konfirmasi' : 'Belum tersedia'),
            ];

            $stepStyles = [
                'done'    => ['circle' => 'bg-emerald-600 border-emerald-600 text-white', 'label' => 'text-slate-900', 'note' => 'text-emerald-600'],
                'active'  => ['circle' => 'bg-sky-50 border-sky-400 text-sky-600 ring-4 ring-sky-100', 'label' => 'text-slate-900', 'note' => 'text-sky-600'],
                'waiting' => ['circle' => 'bg-amber-50 border-amber-300 text-amber-600', 'label' => 'text-slate-900', 'note' => 'text-amber-600'],
                'issue'   => ['circle' => 'bg-rose-50 border-rose-300 text-rose-600', 'label' => 'text-slate-900', 'note' => 'text-rose-600'],
                'pending' => ['circle' => 'bg-slate-50 border-slate-200 text-slate-400', 'label' => 'text-slate-500', 'note' => 'text-slate-400'],
            ];

            $steps = [
                ['name' => 'Formulir', 'svg' => '<rect x="8" y="2" width="8" height="4" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 12h6"></path><path d="M9 16h6"></path>'],
                ['name' => 'Unggah Berkas', 'svg' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m17 8-5-5-5 5"></path><path d="M12 3v12"></path>'],
                ['name' => 'Verifikasi Berkas', 'svg' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path>'],
                ['name' => 'Pembayaran', 'svg' => '<rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path>'],
                ['name' => 'Verifikasi Bayar', 'svg' => '<circle cx="12" cy="12" r="9"></circle><path d="m8.5 12.5 2.5 2.5 4.5-5"></path>'],
                ['name' => 'Seleksi', 'svg' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="m17 11 2 2 4-4"></path>'],
                ['name' => 'Pengumuman', 'svg' => '<path d="m3 11 18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>'],
                ['name' => 'Daftar Ulang', 'svg' => '<path d="M22 10v6"></path><path d="M2 10 12 5l10 5-10 5-10-5Z"></path><path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"></path>'],
            ];

            $stepDone = count(array_filter($stepStates, fn ($state) => $state === 'done'));
            $progress  = (int) round(($stepDone / 8) * 100);

            // ── Link WA (logika lama dipertahankan) ──
            $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
            $linkWaJenjang = $pdft->daftarUlang?->link_grup_wa
                ?? \App\Models\PengaturanSpmb::aktif()
                    ->where('jenjang', $pdft->jenjang)
                    ->value('link_grup_wa');
        ?>

        <article class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden <?php echo e(!$loop->first ? 'mt-5' : ''); ?>">
            
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">
                            <?php echo e($pdft->jenjang); ?>

                        </span>
                        <span class="font-mono font-semibold text-xs text-slate-400">
                            #<?php echo e($pdft->nomor_pendaftaran); ?>

                        </span>
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mt-1.5 break-words">
                        <?php echo e($pdft->nama_siswa); ?>

                    </h2>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-semibold shrink-0 self-start sm:self-auto <?php echo e($statusBadge['class']); ?>">
                    <?php echo e($statusBadge['label']); ?>

                </span>
            </div>

            
            <div class="px-5 pt-5 pb-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 class="text-sm font-semibold text-slate-900">Tahapan Pendaftaran</h3>
                    <span class="text-xs text-slate-500">
                        <span class="font-semibold text-emerald-600"><?php echo e($stepDone); ?></span> / 8 tahap selesai
                    </span>
                </div>

                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden" role="progressbar"
                     aria-valuenow="<?php echo e($progress); ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: <?php echo e($progress); ?>%"></div>
                </div>

                <div class="mt-5 grid grid-cols-4 lg:grid-cols-8 gap-x-1 gap-y-5">
                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $state = $stepStates[$i];
                            $st = $stepStyles[$state];
                        ?>
                        <div class="flex flex-col items-center text-center min-w-0">
                            <span class="w-8 h-8 rounded-full border-2 flex items-center justify-center shrink-0 <?php echo e($st['circle']); ?>">
                                <?php if($state === 'done'): ?>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.25"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m5 12 5 5L20 7"></path>
                                    </svg>
                                <?php else: ?>
                                    <span class="text-[11px] font-bold"><?php echo e($i + 1); ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="mt-2 text-[10px] leading-tight font-semibold px-0.5 <?php echo e($st['label']); ?>">
                                <?php echo e($step['name']); ?>

                            </span>
                            <span class="mt-0.5 text-[9px] leading-tight px-0.5 <?php echo e($st['note']); ?>">
                                <?php echo e($stepNotes[$i]); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-6 h-6 rounded-md bg-emerald-600 text-white flex items-center justify-center text-[11px] font-bold shrink-0">
                        <?php echo e($langkahAktif); ?>

                    </span>
                    <h3 class="text-sm font-semibold text-slate-900">Tahap Saat Ini</h3>
                </div>

                <?php if($langkahAktif === 1): ?>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 11v5"></path>
                                <path d="M12 8h.01"></path>
                            </svg>
                            <div class="min-w-0 text-sm text-emerald-800">
                                <p class="font-semibold">Lengkapi formulir dan berkas pendaftaran</p>
                                <p class="mt-0.5 text-emerald-700">
                                    Isi data calon peserta didik, unggah berkas persyaratan, lalu kirim pendaftaran.
                                    Data tidak dapat diubah setelah dikirim.
                                </p>
                            </div>
                        </div>
                    </div>

                    <?php if(session('masalah_submit')): ?>
                        <div class="mt-3 rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <p class="text-sm font-semibold text-rose-800">Pendaftaran belum lengkap:</p>
                            <ul class="mt-1.5 space-y-1 text-sm text-rose-700 list-disc list-inside">
                                <?php $__currentLoopData = session('masalah_submit'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $masalah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($masalah); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="<?php echo e(route('user.pendaftaran.edit', $pdft)); ?>"
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                            </svg>
                            Lengkapi Formulir &amp; Berkas
                        </a>

                        <?php if($pdft->status === 'draft'): ?>
                            <button type="button" data-modal-open="previewModal-<?php echo e($pdft->id); ?>"
                                    class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m22 2-7 20-4-9-9-4Z"></path>
                                    <path d="M22 2 11 13"></path>
                                </svg>
                                Kirim Pendaftaran
                            </button>
                        <?php endif; ?>
                    </div>

                <?php elseif($langkahAktif === 2): ?>
                    <?php if($s2_tolak): ?>
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <p class="text-sm font-semibold text-rose-800">Bukti pembayaran ditolak</p>
                            <p class="mt-0.5 text-sm text-rose-700">
                                Alasan: <?php echo e($pdft->pembayaran->keterangan ?? '-'); ?>. Silakan unggah ulang bukti pembayaran yang benar.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('user.pembayaran.show', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <path d="m17 8-5-5-5 5"></path>
                                    <path d="M12 3v12"></path>
                                </svg>
                                Upload Ulang Bukti Bayar
                            </a>
                        </div>
                    <?php elseif($s2_wait): ?>
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="text-sm font-semibold text-amber-800">Bukti pembayaran sedang diverifikasi</p>
                            <p class="mt-0.5 text-sm text-amber-700">
                                Bukti pembayaran sudah diterima. Mohon tunggu admin memverifikasi (1&ndash;2 hari kerja).
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('user.pembayaran.show', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                                Lihat Status Pembayaran
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="rounded-xl border border-sky-200 bg-sky-50 p-4">
                            <p class="text-sm font-semibold text-sky-800">Lakukan pembayaran biaya pendaftaran</p>
                            <p class="mt-0.5 text-sm text-sky-700">
                                Transfer sesuai biaya pendaftaran, lalu unggah bukti pembayaran pada halaman pembayaran.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('user.pembayaran.show', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <path d="M2 10h20"></path>
                                </svg>
                                Upload Bukti Pembayaran
                            </a>
                        </div>
                    <?php endif; ?>

                <?php elseif($langkahAktif === 3): ?>
                    <div class="rounded-xl border border-sky-200 bg-sky-50 p-4">
                        <p class="text-sm font-semibold text-sky-800">Semua tahap administrasi selesai</p>
                        <p class="mt-0.5 text-sm text-sky-700">
                            Mohon tunggu pengumuman hasil seleksi dari panitia PPDB. Anda akan menerima notifikasi
                            saat hasil sudah diumumkan.
                        </p>
                    </div>
                    <div class="mt-4">
                        <a href="<?php echo e(route('user.pendaftaran.status', $pdft)); ?>"
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 11v5"></path>
                                <path d="M12 8h.01"></path>
                            </svg>
                            Lihat Detail Status
                        </a>
                    </div>

                <?php else: ?>
                    <?php if($s5_lulus): ?>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-sm font-semibold text-emerald-800">Selamat, Anda dinyatakan LULUS!</p>
                            <p class="mt-0.5 text-sm text-emerald-700">
                                <?php echo e($pdft->nama_siswa); ?> dinyatakan lulus seleksi PPDB. Segera lakukan konfirmasi daftar ulang.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('user.daftar_ulang.show', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9Z"></path>
                                </svg>
                                Konfirmasi Daftar Ulang
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <p class="text-sm font-semibold text-rose-800">Hasil seleksi telah diumumkan</p>
                            <p class="mt-0.5 text-sm text-rose-700">
                                <?php echo e($pdft->nama_siswa); ?> dinyatakan tidak lulus seleksi PPDB. Terima kasih sudah mendaftar.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo e(route('user.pendaftaran.status', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 11v5"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                Lihat Detail
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if($s1_done): ?>
                    <div class="mt-4 pt-4 border-t border-slate-200/70 flex flex-wrap gap-2">
                        <a href="<?php echo e(route('user.dokumen.show', $pdft)); ?>"
                           class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
                            </svg>
                            Dokumen
                        </a>
                        <a href="<?php echo e(route('user.pembayaran.show', $pdft)); ?>"
                           class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <path d="M2 10h20"></path>
                            </svg>
                            Bukti Pembayaran
                        </a>
                        <?php if($langkahAktif < 3): ?>
                            <a href="<?php echo e(route('user.pendaftaran.status', $pdft)); ?>"
                               class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 11v5"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                Lihat Status
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                
                <?php if(($s2_done && $linkWaUmum) || ($s5_lulus && $linkWaJenjang)): ?>
                    <div class="mt-4 space-y-2">
                        <?php if($s2_done && $linkWaUmum): ?>
                            <a href="<?php echo e($linkWaUmum); ?>" target="_blank" rel="noopener"
                               class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                    <path d="M8 12h.01"></path>
                                    <path d="M12 12h.01"></path>
                                    <path d="M16 12h.01"></path>
                                </svg>
                                Gabung Grup WA Informasi PPDB
                                <span class="text-emerald-100 text-xs font-normal">(Semua Jenjang)</span>
                            </a>
                        <?php endif; ?>

                        <?php if($s5_lulus && $linkWaJenjang): ?>
                            <a href="<?php echo e($linkWaJenjang); ?>" target="_blank" rel="noopener"
                               class="flex items-center justify-center gap-2 w-full bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                    <path d="M8 12h.01"></path>
                                    <path d="M12 12h.01"></path>
                                    <path d="M16 12h.01"></path>
                                </svg>
                                Gabung Grup WA <?php echo e($pdft->jenjang); ?>

                                <span class="text-teal-100 text-xs font-normal">(Khusus Peserta Lulus)</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="px-5 py-3.5 border-t border-slate-100 bg-white flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <path d="M2 10h20"></path>
                    </svg>
                    Pembayaran:
                    <?php if($pdft->pembayaran): ?>
                        <?php if($s2_done): ?>
                            <span class="font-semibold text-emerald-600">Diterima</span>
                        <?php elseif($s2_tolak): ?>
                            <span class="font-semibold text-rose-600">Ditolak</span>
                        <?php else: ?>
                            <span class="font-semibold text-amber-600">Menunggu Verifikasi</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="font-semibold text-slate-400">Belum Upload</span>
                    <?php endif; ?>
                </span>

                <?php if($s2_done && $linkWaUmum): ?>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                            <path d="M8 12h.01"></path>
                            <path d="M12 12h.01"></path>
                            <path d="M16 12h.01"></path>
                        </svg>
                        Grup WA Umum:
                        <a href="<?php echo e($linkWaUmum); ?>" target="_blank" rel="noopener"
                           class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                            Bergabung &rarr;
                        </a>
                    </span>
                <?php endif; ?>

                <?php if($s5_lulus && $linkWaJenjang): ?>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                            <path d="M8 12h.01"></path>
                            <path d="M12 12h.01"></path>
                            <path d="M16 12h.01"></path>
                        </svg>
                        Grup WA <?php echo e($pdft->jenjang); ?>:
                        <a href="<?php echo e($linkWaJenjang); ?>" target="_blank" rel="noopener"
                           class="font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                            Bergabung &rarr;
                        </a>
                    </span>
                <?php endif; ?>
            </div>

            
            <?php if($pdft->status === 'draft'): ?>
                <div id="previewModal-<?php echo e($pdft->id); ?>" class="fixed inset-0 z-50 hidden" data-modal aria-hidden="true">
                    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-xs" data-modal-close></div>

                    <div class="relative flex min-h-full items-center justify-center p-4">
                        <div class="w-full max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-xl max-h-[88vh] flex flex-col overflow-hidden"
                             role="dialog" aria-modal="true" aria-labelledby="previewModalTitle-<?php echo e($pdft->id); ?>">
                            <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0">
                                <div>
                                    <h3 id="previewModalTitle-<?php echo e($pdft->id); ?>" class="text-base font-bold text-slate-900">
                                        Preview Pendaftaran
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Periksa kembali data sebelum mengirim pendaftaran.
                                    </p>
                                </div>
                                <button type="button" data-modal-close aria-label="Tutup preview"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M18 6 6 18"></path>
                                        <path d="m6 6 12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="px-5 py-4 overflow-y-auto space-y-4 text-sm">
                                <div class="rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200 flex items-center gap-2 text-xs font-semibold text-slate-700">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        Data Calon Siswa
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Nama Lengkap</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->nama_siswa); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Jenjang</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->jenjang); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Jenis Kelamin</span>
                                            <span class="font-medium text-slate-800 text-right">
                                                <?php echo e($pdft->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?>

                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Tanggal Lahir</span>
                                            <span class="font-medium text-slate-800 text-right">
                                                <?php echo e($pdft->tanggal_lahir?->format('d F Y')); ?>

                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Tempat Lahir</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->tempat_lahir ?? '-'); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Asal Sekolah</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->asal_sekolah ?? '-'); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Alamat</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->alamat ?? '-'); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200 flex items-center gap-2 text-xs font-semibold text-slate-700">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                        Data Orang Tua / Wali
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Nama Ayah</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->nama_ayah ?? '-'); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">Nama Ibu</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->nama_ibu ?? '-'); ?></span>
                                        </div>
                                        <div class="flex items-start justify-between gap-4 px-4 py-2.5">
                                            <span class="text-slate-500">No. HP / WA</span>
                                            <span class="font-medium text-slate-800 text-right"><?php echo e($pdft->no_hp_ortu); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200 flex items-center gap-2 text-xs font-semibold text-slate-700">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
                                        </svg>
                                        Berkas yang Diunggah
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        <?php $__empty_2 = true; $__currentLoopData = $pdft->dokumens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <div class="flex items-center gap-3 px-4 py-2.5">
                                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <path d="M14 2v6h6"></path>
                                                    <path d="m9 15 2 2 4-4"></path>
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <p class="font-medium text-slate-800 truncate">
                                                        <?php echo e(ucfirst(str_replace('_', ' ', $dok->jenis_dokumen))); ?>

                                                    </p>
                                                    <p class="text-xs text-slate-400 truncate"><?php echo e($dok->nama_file_asli); ?></p>
                                                </div>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full border border-emerald-200 bg-emerald-50 text-emerald-700 text-[10px] font-semibold shrink-0">
                                                    Terupload
                                                </span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <div class="flex items-center gap-2 px-4 py-3 text-sm text-slate-500">
                                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                                    <path d="M12 9v4"></path>
                                                    <path d="M12 17h.01"></path>
                                                </svg>
                                                Belum ada berkas yang diunggah.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60 flex flex-wrap items-center justify-end gap-2 shrink-0">
                                <button type="button" data-modal-close
                                        class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                                    Periksa Lagi
                                </button>
                                <form action="<?php echo e(route('user.pendaftaran.submit', $pdft)); ?>" method="POST" class="inline-flex">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="m22 2-7 20-4-9-9-4Z"></path>
                                            <path d="M22 2 11 13"></path>
                                        </svg>
                                        Ya, Kirim Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-14 text-center flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-5">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="8" y="2" width="8" height="4" rx="1"></rect>
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <path d="M9 12h6"></path>
                    <path d="M9 16h6"></path>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Pendaftaran</h2>
            <p class="text-sm text-slate-500 max-w-md mt-1.5 mb-6">
                Klik tombol di bawah untuk memulai pengisian formulir pendaftaran peserta didik baru PPDB.
            </p>
            <a href="<?php echo e(route('user.pendaftaran.create')); ?>"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl text-sm shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Mulai Pendaftaran
            </a>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            function openModal(id) {
                var modal = document.getElementById(id);
                if (!modal) return;

                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal(modal) {
                if (!modal) return;

                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');

                if (!document.querySelector('[data-modal]:not(.hidden)')) {
                    document.body.classList.remove('overflow-hidden');
                }
            }

            document.addEventListener('click', function (event) {
                var opener = event.target.closest('[data-modal-open]');
                if (opener) {
                    openModal(opener.getAttribute('data-modal-open'));
                    return;
                }

                var closer = event.target.closest('[data-modal-close]');
                if (closer) {
                    closeModal(closer.closest('[data-modal]'));
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;

                document.querySelectorAll('[data-modal]:not(.hidden)').forEach(closeModal);
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\user\pendaftaran\index.blade.php ENDPATH**/ ?>