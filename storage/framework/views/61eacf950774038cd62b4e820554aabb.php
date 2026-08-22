<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">📊 Dashboard Admin PPDB</h4>
        <small class="text-muted">SD IT NURUL UMMAH TIGO JANGKO | Tahun Ajaran 2026/2027</small>
    </div>
    <a href="<?php echo e(route('admin.pendaftaran.index')); ?>" class="btn btn-primary">
        <i class="bi bi-people me-1"></i> Kelola Pendaftar
    </a>
</div>


<div class="row mb-4">
    <?php
    $cards = [
        ['label' => 'Total Pendaftar', 'value' => $stats['total_pendaftar'], 'icon' => 'people', 'color' => '#1a6b3a', 'bg' => '#d6eaf8'],
        ['label' => 'Lulus Seleksi',   'value' => $stats['total_lulus'],     'icon' => 'trophy',  'color' => '#148f77', 'bg' => '#d5f5e3'],
        ['label' => 'Tidak Lulus',     'value' => $stats['total_tidak_lulus'],'icon' => 'x-circle','color' => '#c0392b', 'bg' => '#fadbd8'],
        ['label' => 'Sedang Review',   'value' => $stats['menunggu_verifikasi'],'icon'=>'hourglass','color' => '#d68910','bg' => '#fef9e7'],
        ['label' => 'Bayar Menunggu',  'value' => $stats['pembayaran_menunggu'],'icon'=>'credit-card','color'=>'#6c3483','bg'=>'#e8daef'],
        ['label' => 'Total User',      'value' => $stats['total_user'],      'icon' => 'person',  'color' => '#117a65', 'bg' => '#d1f2eb'],
    ];
    ?>

    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm" style="background: <?php echo e($card['bg']); ?>">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small mb-1"><?php echo e($card['label']); ?></h6>
                    <h3 class="mb-0 fw-bold" style="color: <?php echo e($card['color']); ?>"><?php echo e($card['value']); ?></h3>
                </div>
                <div class="fs-1" style="color: <?php echo e($card['color']); ?>">
                    <i class="bi bi-<?php echo e($card['icon']); ?>"></i>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="row g-3 mb-4">

    
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">
                        <i class="bi bi-bar-chart me-2"></i>
                        Grafik Pendaftaran per Bulan
                    </h6>
                    <small class="text-muted fw-normal">Tahun <?php echo e(date('Y')); ?></small>
                </div>
            </div>
            <div class="card-body">
                <canvas id="chartBulanan" height="120"></canvas>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Status Pendaftar
                </h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="chartStatus" height="180"></canvas>
                <div class="mt-2" style="font-size:.75rem">
                    <?php $__currentLoopData = $grafikStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="width:10px;height:10px;border-radius:50%;display:inline-block;
                            background:<?php echo e(['draft'=>'#9ca3af','submitted'=>'#0d6efd','lulus'=>'#1a6b3a','tidak_lulus'=>'#dc3545'][$st->status] ?? '#aaa'); ?>">
                        </span>
                        <span><?php echo e(ucfirst($st->status)); ?>: <strong><?php echo e($st->total); ?></strong></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const bulanLabel = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

// ── Chart 1: Bar bulanan ──
new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: bulanLabel,
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: [<?php echo e(implode(',', array_values($dataBulanan))); ?>],
            backgroundColor: 'rgba(26,107,58,.7)',
            borderColor: '#1a6b3a',
            borderWidth: 1,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// ── Chart 2: Donut status ──
<?php
    $statusLabels = $grafikStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray();
    $statusData   = $grafikStatus->pluck('total')->toArray();
    $statusColors = $grafikStatus->pluck('status')->map(fn($s) => match($s) {
        'draft'       => '#9ca3af',
        'submitted'   => '#0d6efd',
        'lulus'       => '#1a6b3a',
        'tidak_lulus' => '#dc3545',
        default       => '#aaa',
    })->toArray();
?>
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($statusLabels); ?>,
        datasets: [{
            data: <?php echo json_encode($statusData); ?>,
            backgroundColor: <?php echo json_encode($statusColors); ?>,
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        cutout: '65%',
    }
});
</script>
<?php $__env->stopPush(); ?>



<div class="row mb-4">
    
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-white">🏫 Pendaftar Per Jenjang</h6>
            </div>
            <div class="card-body">
                <?php $__currentLoopData = $perJenjang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenjang => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-secondary"><?php echo e($jenjang); ?></span>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:120px; background:#e9ecef; border-radius:4px; height:8px">
                            <div style="width:<?php echo e($stats['total_pendaftar'] > 0 ? (($item->total / $stats['total_pendaftar']) * 100) : 0); ?>%; background:#1a6b3a; height:8px; border-radius:4px"></div>
                        </div>
                        <span class="badge" style="background:#1a6b3a"><?php echo e($item->total); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="col-md-8 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-white">📝 Calon Siswa Baru Terkini</h6>
                <a href="<?php echo e(route('admin.pendaftaran.index')); ?>" class="btn btn-sm btn-outline-primary text-decoration-none">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama Siswa</th>
                                <th>Jenjang</th>
                                <th>Orang Tua</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php $__empty_1 = true; $__currentLoopData = $pendaftaranTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark"><?php echo e($p->nama_siswa); ?></div>
                                    <small class="text-muted"><?php echo e($p->nomor_pendaftaran); ?></small>
                                </td>
                                <td><span class="badge bg-secondary px-2.5 py-1.5"><?php echo e($p->jenjang); ?></span></td>
                                <td>
                                    <div class="text-dark"><?php echo e($p->nama_ayah); ?></div>
                                    <small class="text-muted"><?php echo e($p->no_hp_ortu); ?></small>
                                </td>
                                <td><span class="status-<?php echo e($p->status); ?>"><?php echo e(method_exists($p, 'labelStatus') ? $p->labelStatus() : ucfirst($p->status)); ?></span></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('admin.pendaftaran.show', $p)); ?>" class="btn btn-sm btn-outline-primary btn-icon rounded-circle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar yang masuk.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Parsing Data Penampung dari Laravel Controller
        const dataBulananGlobal = <?php echo json_encode(array_values($dataBulanan), 15, 512) ?>;
        const dataSDIT = <?php echo json_encode(array_values($dataJenjang['SDIT'] ?? array_fill(1, 12, 0))) ?>;

        // Parsing Data Status (Pie Chart)
        const grafikStatusRaw = <?php echo json_encode($grafikStatus, 15, 512) ?>;
        const labelStatus = grafikStatusRaw.map(item => item.status ? item.status.toUpperCase() : 'UNKNOWN');
        const jumlahStatus = grafikStatusRaw.map(item => item.total);

        const labelBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // 2. Render Grafik Gabungan Tren Bulanan & Jenjang (Chart 1)
        const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctxBulanan, {
            type: 'bar',
            data: {
                labels: labelBulan,
                datasets: [
                    {
                        label: 'Tren Total Pendaftar',
                        data: dataBulananGlobal,
                        backgroundColor: 'rgba(26, 107, 58, 0.1)',
                        borderColor: '#1a6b3a',
                        borderWidth: 2,
                        type: 'line',
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'SDIT',
                        data: dataSDIT,
                        backgroundColor: '#d5f5e3',
                        borderColor: '#2ecc71',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // 3. Render Grafik Lingkaran Proporsi Status (Chart 2)
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'pie',
            data: {
                labels: labelStatus.length > 0 ? labelStatus : ['Belum Ada Data'],
                datasets: [{
                    data: jumlahStatus.length > 0 ? jumlahStatus : [0],
                    backgroundColor: ['#148f77', '#c0392b', '#d68910', '#34495e', '#3498db', '#7f8c8d'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>