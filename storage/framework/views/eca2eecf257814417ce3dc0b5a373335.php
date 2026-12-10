<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>

<!-- ── PAGE HEADER ── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Admin PPDB</h1>
        <p class="text-slate-500 text-sm mt-0.5">SD IT Nurul Ummah &bull; Tahun Ajaran 2026/2027</p>
    </div>
    <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition-colors shadow-sm shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"></path>
        </svg>
        Kelola Pendaftar
    </a>
</div>

<!-- ── SECTION 1: STATISTIK KARTU UTAMA (6 KPI) ── -->
<?php
$cards = [
    [
        'label'     => 'Total Pendaftar',
        'value'     => $stats['total_pendaftar'],
        'accent'    => 'bg-blue-50',
        'iconColor' => 'text-blue-600',
        'trend'     => 'Tahun ajaran 2026/2027',
        'icon'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    ],
    [
        'label'     => 'Lulus Seleksi',
        'value'     => $stats['total_lulus'],
        'accent'    => 'bg-emerald-50',
        'iconColor' => 'text-emerald-600',
        'trend'     => 'Tahun ajaran 2026/2027',
        'icon'      => '<circle cx="12" cy="8" r="7"/><path d="M8.21 13.89 7 23l5-3 5 3-1.21-9.12"/>',
    ],
    [
        'label'     => 'Tidak Lulus',
        'value'     => $stats['total_tidak_lulus'],
        'accent'    => 'bg-rose-50',
        'iconColor' => 'text-rose-600',
        'trend'     => 'Tahun ajaran 2026/2027',
        'icon'      => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
    ],
    [
        'label'     => 'Sedang Review',
        'value'     => $stats['menunggu_verifikasi'],
        'accent'    => 'bg-amber-50',
        'iconColor' => 'text-amber-600',
        'trend'     => 'Belum ada perubahan',
        'icon'      => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
    ],
    [
        'label'     => 'Bayar Menunggu',
        'value'     => $stats['pembayaran_menunggu'],
        'accent'    => 'bg-purple-50',
        'iconColor' => 'text-purple-600',
        'trend'     => 'Tahun ajaran 2026/2027',
        'icon'      => '<rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
    ],
    [
        'label'     => 'Total User',
        'value'     => $stats['total_user'],
        'accent'    => 'bg-teal-50',
        'iconColor' => 'text-teal-600',
        'trend'     => 'Tahun ajaran 2026/2027',
        'icon'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/>',
    ],
];
?>

<div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="h-full bg-white border border-slate-200 rounded-xl p-4 flex flex-col hover:border-slate-300 hover:shadow-sm transition-all">
        <div class="<?php echo e($card['accent']); ?> w-10 h-10 rounded-lg flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 <?php echo e($card['iconColor']); ?>" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <?php echo $card['icon']; ?>

            </svg>
        </div>

        <p class="mt-4 text-2xl font-bold text-slate-900 leading-none"><?php echo e($card['value']); ?></p>
        <p class="mt-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500 leading-tight"><?php echo e($card['label']); ?></p>
        <p class="mt-auto pt-2 text-[10px] sm:text-[11px] text-slate-400 whitespace-nowrap overflow-hidden text-ellipsis"><?php echo e($card['trend']); ?></p>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- ── SECTION 2: GRAFIK PENDAFTARAN ── -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

    <!-- Grafik Bar: Pendaftaran per Bulan -->
    <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-slate-900">Grafik Pendaftaran per Bulan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tahun <?php echo e(date('Y')); ?></p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="relative h-64 sm:h-72">
                <canvas id="chartBulanan"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik Donut: Status Pendaftar -->
    <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                        <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-slate-900">Status Pendaftar</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Distribusi status saat ini</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <?php if(count($grafikStatus) === 0): ?>
            <div class="flex flex-col items-center justify-center text-center py-8">
                <svg class="w-10 h-10 text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada data untuk ditampilkan</p>
            </div>
            <?php else: ?>
            <div class="relative h-52 mb-4">
                <canvas id="chartStatus"></canvas>
            </div>
            <div class="space-y-2">
                <?php $__currentLoopData = $grafikStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-2.5 text-sm">
                    <span class="w-2 h-2 rounded-full shrink-0"
                          <?php
                          $color = match($st->status) {
                              'draft'       => '#9ca3af',
                              'submitted'   => '#3b82f6',
                              'lulus'       => '#10b981',
                              'tidak_lulus' => '#ef4444',
                              default       => '#94a3b8',
                          };
                          ?>
                          style="background-color: <?php echo e($color); ?>"></span>
                    <span class="text-slate-600"><?php echo e(ucfirst($st->status)); ?>:</span>
                    <span class="font-medium text-slate-900"><?php echo e($st->total); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- ── SECTION 3: REKAP JENJANG & DAFTAR TERBARU ── -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Statistik Per Jenjang Sekolah -->
    <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-slate-900">Pendaftar Per Jenjang</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rekap seluruh jenjang</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <?php if(count($perJenjang) === 0): ?>
            <div class="flex flex-col items-center justify-center text-center py-8">
                <svg class="w-10 h-10 text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada data untuk ditampilkan</p>
            </div>
            <?php else: ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $perJenjang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenjang => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-slate-600"><?php echo e($jenjang); ?></span>
                        <span class="text-xs font-bold text-slate-900"><?php echo e($item->total); ?></span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                        <?php
                            $pct = $stats['total_pendaftar'] > 0 ? (($item->total / $stats['total_pendaftar']) * 100) : 0;
                        ?>
                        <div class="bg-emerald-600 h-1.5 rounded-full" style="width: <?php echo e($pct); ?>%"></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabel Pendaftar Terbaru -->
    <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-slate-900 truncate">Calon Siswa Baru Terkini</h3>
                    <p class="text-xs text-slate-500 mt-0.5">5 pendaftar terakhir</p>
                </div>
            </div>
            <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
               class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-600 bg-slate-50 rounded-lg hover:bg-slate-100 border border-slate-200 transition-colors shrink-0">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jenjang</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Orang Tua</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $pendaftaranTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-slate-900"><?php echo e($p->nama_siswa); ?></div>
                                <p class="text-xs text-slate-500"><?php echo e($p->nomor_pendaftaran); ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                    <?php echo e($p->jenjang); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-slate-900"><?php echo e($p->nama_ayah); ?></div>
                                <p class="text-xs text-slate-500"><?php echo e($p->no_hp_ortu); ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <?php
                                $statusColor = match($p->status) {
                                    'draft'       => 'bg-slate-100 text-slate-600',
                                    'submitted'   => 'bg-blue-100 text-blue-700',
                                    'lulus'       => 'bg-emerald-100 text-emerald-700',
                                    'tidak_lulus' => 'bg-rose-100 text-rose-700',
                                    default       => 'bg-slate-100 text-slate-600',
                                };
                                ?>
                                <span class="px-2 py-1 rounded text-xs font-medium <?php echo e($statusColor); ?>">
                                    <?php echo e(method_exists($p, 'labelStatus') ? $p->labelStatus() : ucfirst($p->status)); ?>

                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?php echo e(route('admin.pendaftaran.show', $p)); ?>"
                                   class="w-8 h-8 rounded-lg bg-slate-100 inline-flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-10 h-10 text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                                    </svg>
                                    <h3 class="text-sm font-semibold text-slate-900">Belum ada data pendaftar</h3>
                                    <p class="text-xs text-slate-500 mt-1">Data akan muncul setelah pendaftar mengirim formulir.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        return;
    }

    // ── Data dari controller ──
    const labelBulan   = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const dataBulanan  = <?php echo json_encode(array_values($dataBulanan), 15, 512) ?>;
    const dataSDIT     = <?php echo json_encode(array_values($dataJenjang['SDIT'] ?? array_fill(1, 12, 0))) ?>;
    const grafikStatus = <?php echo json_encode($grafikStatus, 15, 512) ?>;

    // ── Chart 1: tren bulanan + SDIT ──
    const ctxBulanan = document.getElementById('chartBulanan');
    if (ctxBulanan) {
        new Chart(ctxBulanan, {
            type: 'bar',
            data: {
                labels: labelBulan,
                datasets: [
                    {
                        label: 'Tren Total Pendaftar',
                        data: dataBulanan,
                        backgroundColor: 'rgba(59, 130, 246, 0.10)',
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        type: 'line',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    },
                    {
                        label: 'SDIT',
                        data: dataSDIT,
                        backgroundColor: 'rgba(16, 185, 129, 0.15)',
                        borderColor: '#10b981',
                        borderWidth: 1,
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, usePointStyle: true } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }

    // ── Chart 2: donut status ──
    const ctxStatus = document.getElementById('chartStatus');
    if (ctxStatus) {
        const statusColors = {
            draft: '#9ca3af',
            submitted: '#3b82f6',
            lulus: '#10b981',
            tidak_lulus: '#ef4444'
        };
        const labels = grafikStatus.map(item => item.status ? item.status.toUpperCase() : 'UNKNOWN');
        const values = grafikStatus.map(item => item.total);
        const colors = grafikStatus.map(item => statusColors[item.status] || '#94a3b8');

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                }
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>