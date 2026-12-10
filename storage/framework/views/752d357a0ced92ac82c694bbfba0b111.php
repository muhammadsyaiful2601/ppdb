
<?php $__env->startSection('title', 'Dashboard Kepala Sekolah'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Kepala Sekolah</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dashboard Monitoring PPDB</h1>
            <p class="mt-1 text-sm text-slate-500">SD IT NURUL UMMAH TIGO JANGKO — Tahun Ajaran <?php echo e(date('Y')); ?>/<?php echo e(date('Y') + 1); ?></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Mode Monitoring</span>
            <a href="<?php echo e(route('kepala_sekolah.export')); ?>"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Export Excel
            </a>
        </div>
    </div>

    <section class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-base font-semibold text-slate-900">Status Pendaftaran</h2>
            <p class="mt-1 text-xs text-slate-500">Buka atau tutup pendaftaran untuk mengatur tombol daftar di landing page.</p>
        </div>
        <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5">
            <?php $__empty_1 = true; $__currentLoopData = $pengaturans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenjang => $pengaturan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex flex-col gap-3 rounded-lg border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900"><?php echo e($jenjang); ?></p>
                        <p class="mt-1 text-xs text-slate-500">
                            Tahun ajaran <?php echo e($pengaturan->tahun_ajaran); ?>

                            <span class="mx-1">·</span>
                            Biaya Rp <?php echo e(number_format($pengaturan->biaya_pendaftaran, 0, ',', '.')); ?>

                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium <?php echo e($pengaturan->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'); ?>">
                            <?php echo e($pengaturan->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

                        </span>
                        <?php if(auth()->user()->role === 'kepala_sekolah'): ?>
                            <form action="<?php echo e(route('kepala_sekolah.pengaturan.toggle', $pengaturan)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <input type="hidden" name="is_aktif" value="<?php echo e($pengaturan->is_aktif ? 0 : 1); ?>">
                                <button type="submit"
                                    class="rounded-lg border px-3 py-1.5 text-xs font-medium transition-colors <?php echo e($pengaturan->is_aktif ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'); ?>">
                                    <?php echo e($pengaturan->is_aktif ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-500 sm:col-span-2">Pengaturan pendaftaran belum dibuat. Hubungi Admin untuk menambahkan pengaturan PPDB.</p>
            <?php endif; ?>
        </div>
    </section>

    <div class="mb-6 grid grid-cols-2 gap-3 xl:grid-cols-4">
        <?php $__currentLoopData = [
            ['label' => 'Total Pendaftar', 'value' => $statistik['total'], 'color' => 'text-slate-900', 'accent' => 'border-slate-300'],
            ['label' => 'Dinyatakan Lulus', 'value' => $statistik['lulus'], 'color' => 'text-emerald-700', 'accent' => 'border-emerald-500'],
            ['label' => 'Sedang Diproses', 'value' => $statistik['proses'], 'color' => 'text-amber-700', 'accent' => 'border-amber-500'],
            ['label' => 'Tidak Lulus', 'value' => $statistik['tidak_lulus'], 'color' => 'text-rose-700', 'accent' => 'border-rose-500'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="rounded-xl border border-slate-200 border-l-4 bg-white p-5 shadow-xs <?php echo e($stat['accent']); ?>">
                <p class="text-sm font-medium text-slate-500"><?php echo e($stat['label']); ?></p>
                <p class="mt-2 text-3xl font-bold tracking-tight <?php echo e($stat['color']); ?>"><?php echo e($stat['value']); ?></p>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-5 xl:grid-cols-5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-3">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Pendaftaran per Bulan</h2>
                <span class="text-xs text-slate-500">Tahun <?php echo e(date('Y')); ?></span>
            </div>
            <div class="p-4 sm:p-5">
                <canvas id="chartBulanan" height="110"></canvas>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Proporsi Status Pendaftar</h2>
            </div>
            <div class="flex flex-col items-center p-4 sm:p-5">
                <div class="w-full max-w-xs"><canvas id="chartStatus" height="170"></canvas></div>
                <div class="mt-4 w-full space-y-2 text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $grafikStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-slate-600">
                                <span class="h-2.5 w-2.5 rounded-full" style="background:<?php echo e(['draft'=>'#94a3b8','submitted'=>'#0284c7','review'=>'#f59e0b','lulus'=>'#059669','tidak_lulus'=>'#e11d48'][$st->status] ?? '#64748b'); ?>"></span>
                                <?php echo e(ucfirst(str_replace('_', ' ', $st->status))); ?>

                            </span>
                            <strong class="text-slate-900"><?php echo e($st->total); ?></strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-center text-sm text-slate-500">Belum ada data.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <div class="mb-6">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Rekap Pendaftaran per Jenjang</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Jenjang</th>
                            <th class="px-4 py-3 text-center">Total Daftar</th>
                            <th class="px-4 py-3 text-center">Lulus</th>
                            <th class="px-4 py-3 text-center">Tidak Lulus</th>
                            <th class="px-4 py-3 text-center">Proses</th>
                            <th class="px-4 py-3 text-center">Draft</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $data = $perJenjang[$j] ?? collect();
                                $total = $data->sum('total');
                                $lulus = $data->where('status', 'lulus')->sum('total');
                                $tl = $data->where('status', 'tidak_lulus')->sum('total');
                                $proses = $data->whereNotIn('status', ['lulus', 'tidak_lulus', 'draft'])->sum('total');
                                $draft = $data->where('status', 'draft')->sum('total');
                            ?>
                            <tr>
                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"><?php echo e($j); ?></span></td>
                                <td class="px-4 py-3 text-center font-semibold"><?php echo e($total); ?></td>
                                <td class="px-4 py-3 text-center text-emerald-700"><?php echo e($lulus); ?></td>
                                <td class="px-4 py-3 text-center text-rose-700"><?php echo e($tl); ?></td>
                                <td class="px-4 py-3 text-center text-amber-700"><?php echo e($proses); ?></td>
                                <td class="px-4 py-3 text-center text-slate-500"><?php echo e($draft); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot class="border-t border-slate-200 bg-slate-50 font-semibold text-slate-900">
                        <tr>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-center"><?php echo e($statistik['total']); ?></td>
                            <td class="px-4 py-3 text-center text-emerald-700"><?php echo e($statistik['lulus']); ?></td>
                            <td class="px-4 py-3 text-center text-rose-700"><?php echo e($statistik['tidak_lulus']); ?></td>
                            <td class="px-4 py-3 text-center text-amber-700"><?php echo e($statistik['proses']); ?></td>
                            <td class="px-4 py-3 text-center text-slate-500"><?php echo e($statistik['draft']); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
        <a href="<?php echo e(route('kepala_sekolah.pendaftar')); ?>"
            class="mt-4 inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Lihat Semua Pendaftar
        </a>
    </div>

    <aside class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3.5 text-sm leading-relaxed text-sky-900">
        <strong>Mode Monitoring:</strong> Anda login sebagai Kepala Sekolah. Anda dapat memantau data dan mengunduh laporan, namun tidak dapat mengubah atau menghapus data pendaftar. Untuk perubahan data, hubungi panitia PPDB.
    </aside>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bulanLabel = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const dataBulanan = <?php echo json_encode(array_values($dataBulanan), 15, 512) ?>;
    const statusRaw = <?php echo json_encode($grafikStatus, 15, 512) ?>;
    const statusColor = { draft:'#94a3b8', submitted:'#0284c7', review:'#f59e0b', lulus:'#059669', tidak_lulus:'#e11d48' };
    const statusLabels = statusRaw.map(s => s.status.replace('_',' ').replace(/\b\w/g, c => c.toUpperCase()));
    const statusData = statusRaw.map(s => s.total);
    const statusColors = statusRaw.map(s => statusColor[s.status] || '#64748b');

    new Chart(document.getElementById('chartBulanan'), {
        type: 'bar',
        data: {
            labels: bulanLabel,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: dataBulanan,
                backgroundColor: 'rgba(5,150,105,.7)',
                borderColor: '#059669',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: statusLabels.length ? statusLabels : ['Belum Ada Data'],
            datasets: [{
                data: statusData.length ? statusData : [0],
                backgroundColor: statusColors.length ? statusColors : ['#e2e8f0'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            cutout: '65%',
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\kepala_sekolah\dashboard.blade.php ENDPATH**/ ?>