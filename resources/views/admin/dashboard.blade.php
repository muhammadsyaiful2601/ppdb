@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ── PAGE HEADER ── -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Admin PPDB</h1>
        <p class="text-slate-500 text-sm mt-0.5">SD IT Nurul Ummah &bull; Tahun Ajaran 2026/2027</p>
    </div>
    <a href="{{ route('admin.pendaftaran.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Kelola Pendaftar
    </a>
</div>

<!-- ── SECTION 1: STATISTIK KARTU UTAMA (6 KPI) ── -->
<div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @php
    $cards = [
        ['label' => 'Total Pendaftar', 'value' => $stats['total_pendaftar'], 'icon' => 'users', 'accent' => 'bg-blue-50', 'iconColor' => 'text-blue-600', 'trend' => 'Tahun ajaran 2026/2027'],
        ['label' => 'Lulus Seleksi',   'value' => $stats['total_lulus'],     'icon' => 'award', 'accent' => 'bg-emerald-50', 'iconColor' => 'text-emerald-600', 'trend' => 'Tahun ajaran 2026/2027'],
        ['label' => 'Tidak Lulus',     'value' => $stats['total_tidak_lulus'],'icon' => 'x-circle','accent' => 'bg-rose-50', 'iconColor' => 'text-rose-600', 'trend' => 'Tahun ajaran 2026/2027'],
        ['label' => 'Sedang Review',   'value' => $stats['menunggu_verifikasi'],'icon' => 'clock','accent' => 'bg-amber-50', 'iconColor' => 'text-amber-600', 'trend' => 'Belum ada perubahan'],
        ['label' => 'Bayar Menunggu',  'value' => $stats['pembayaran_menunggu'],'icon' => 'credit-card','accent' => 'bg-purple-50', 'iconColor' => 'text-purple-600', 'trend' => 'Tahun ajaran 2026/2027'],
        ['label' => 'Total User',      'value' => $stats['total_user'],      'icon' => 'user',  'accent' => 'bg-teal-50', 'iconColor' => 'text-teal-600', 'trend' => 'Tahun ajaran 2026/2027'],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white border border-slate-200 rounded-xl p-5 hover:border-slate-300 transition-colors">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 mb-1">{{ $card['label'] }}</p>
                <p class="text-3xl font-bold text-slate-900 mt-0 mb-2">{{ $card['value'] }}</p>
                <p class="text-xs text-slate-400">{{ $card['trend'] }}</p>
            </div>
            <div class="{{ $card['accent'] }} w-10 h-10 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     @if ($card['icon'] === 'users')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                     @elseif ($card['icon'] === 'award')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h11a2 2 0 012 2v1a2 2 0 01-2 2H7a2 2 0 01-2-2V5zM7 7h2v2H7V7z"></path>
                     @elseif ($card['icon'] === 'x-circle')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                     @elseif ($card['icon'] === 'clock')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                     @elseif ($card['icon'] === 'credit-card')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m-5.5 0c.832 0 1.5.668 1.5 1.5S14.832 13 14 13s-1.5-.668-1.5-1.5S13.168 10 14 10z"></path>
                     @elseif ($card['icon'] === 'user')
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                     @else
                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                     @endif
                     class="{{ $card['iconColor'] }}"></svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- ── SECTION 2: GRAFIK PENDAFTARAN ── -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

    <!-- Grafik Bar: Pendaftaran per Bulan -->
    <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18V3H3zm0 0h18M3 3h18v18H3z"></path>
                </svg>
                <h3 class="text-sm font-semibold text-slate-900">Grafik Pendaftaran per Bulan</h3>
            </div>
            <p class="text-xs text-slate-500 mt-1">Tahun {{ date('Y') }}</p>
        </div>
        <div class="p-6">
            <canvas id="chartBulanan" height="200"></canvas>
        </div>
    </div>

    <!-- Grafik Donut: Status Pendaftar -->
    <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12 4.477 22 12 22"></path>
                </svg>
                <h3 class="text-sm font-semibold text-slate-900">Status Pendaftar</h3>
            </div>
        </div>
        <div class="p-6">
            <canvas id="chartStatus" height="200"></canvas>
            @if (count($grafikStatus) === 0)
            <div class="mt-8 flex flex-col items-center justify-center text-center">
                <svg class="w-12 h-12 text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v1m-4 4a3 3 0 11-6 0 3 3 0 016 0zm6 10a2 2 0 002-2h2a2 2 0 002-2v6a2 2 0 01-2 2 2 2 0 01-2-2v-6a2 2 0 012-2h2a2 2 0 012 2v6a2 2 0 01-2 2H13a2 2 0 01-2-2z"></path>
                </svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada data untuk ditampilkan</p>
            </div>
            @else
            <div class="mt-4 space-y-2">
                @foreach($grafikStatus as $st)
                <div class="flex items-center gap-2.5 text-sm">
                    <span class="w-2 h-2 rounded-full"
                          @php
                          $color = match($st->status) {
                              'draft'       => '#9ca3af',
                              'submitted'   => '#0d6efd',
                              'lulus'       => '#1a6b3a',
                              'tidak_lulus' => '#dc3545',
                              default       => '#aaa',
                          };
                          @endphp
                          style="background-color: {{ $color }}"></span>
                    <span class="text-slate-600">{{ ucfirst($st->status) }}:</span>
                    <span class="font-medium text-slate-900">{{ $st->total }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Chart 1: Bar bulanan ──
new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: [{{ implode(',', array_values($dataBulanan)) }}],
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderColor: '#3b82f6',
            borderWidth: 1,
            borderRadius: 6,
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
@php
    $statusLabels = $grafikStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray();
    $statusData   = $grafikStatus->pluck('total')->toArray();
    $statusColors = $grafikStatus->pluck('status')->map(fn($s) => match($s) {
        'draft'       => '#9ca3af',
        'submitted'   => '#3b82f6',
        'lulus'       => '#10b981',
        'tidak_lulus' => '#ef4444',
        default       => '#94a3b8',
    })->toArray();
@endphp
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($statusLabels) !!},
        datasets: [{
            data: {!! json_encode($statusData) !!},
            backgroundColor: {!! json_encode($statusColors) !!},
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        cutout: '70%',
    }
});
</script>

<!-- ── SECTION 3: REKAP JENJANG & DAFTAR TERBARU ── -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Statistik Per Jenjang Sekolah -->
    <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
                <h3 class="text-sm font-semibold text-slate-900">Pendaftar Per Jenjang</h3>
            </div>
        </div>
        <div class="p-6">
            @if (count($perJenjang) === 0)
            <div class="flex flex-col items-center justify-center text-center py-8">
                <svg class="w-12 h-12 text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v1m-4 4a3 3 0 11-6 0 3 3 0 016 0zm6 10a2 2 0 002-2h2a2 2 0 002-2v6a2 2 0 01-2 2 2 2 0 01-2-2v-6a2 2 0 012-2h2a2 2 0 012 2v6a2 2 0 01-2 2H13a2 2 0 01-2-2z"></path>
                </svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada data untuk ditampilkan</p>
            </div>
            @else
            <div class="space-y-3">
                @foreach($perJenjang as $jenjang => $item)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-slate-600">{{ $jenjang }}</span>
                        <span class="text-xs font-bold text-slate-900">{{ $item->total }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                        @php
                            $pct = $stats['total_pendaftar'] > 0 ? (($item->total / $stats['total_pendaftar']) * 100) : 0;
                        @endphp
                        <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Tabel Pendaftar Terbaru -->
    <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-sm font-semibold text-slate-900">Calon Siswa Baru Terkini</h3>
            </div>
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-600 bg-slate-50 rounded-lg hover:bg-slate-100 border border-slate-200 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Lihat Semua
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
                        @forelse($pendaftaranTerbaru as $p)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-slate-900">{{ $p->nama_siswa }}</div>
                                <p class="text-xs text-slate-500">{{ $p->nomor_pendaftaran }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                    {{ $p->jenjang }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-slate-900">{{ $p->nama_ayah }}</div>
                                <p class="text-xs text-slate-500">{{ $p->no_hp_ortu }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="status-{{ $p->status }} px-2 py-1 rounded text-xs font-medium"
                                      @php
                                      $statusColor = match($p->status) {
                                          'draft'       => 'bg-slate-100 text-slate-600',
                                          'submitted'   => 'bg-blue-100 text-blue-700',
                                          'lulus'       => 'bg-emerald-100 text-emerald-700',
                                          'tidak_lulus' => 'bg-rose-100 text-rose-700',
                                          default       => 'bg-slate-100 text-slate-600',
                                      };
                                      @endphp
                                      class="{{ $statusColor }}">
                                    {{ method_exists($p, 'labelStatus') ? $p->labelStatus() : ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.pendaftaran.show', $p) }}"
                                   class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v1m-4 4a3 3 0 11-6 0 3 3 0 016 0zm6 10a2 2 0 002-2h2a2 2 0 002-2v6a2 2 0 01-2 2 2 2 0 01-2-2v-6a2 2 0 012-2h2a2 2 0 012 2v6a2 2 0 01-2 2H13a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <h3 class="text-sm font-semibold text-slate-900">Belum ada data pendaftar</h3>
                                    <p class="text-xs text-slate-500 mt-1">Mulai menambahkan pendaftar baru</p>
                                    <a href="{{ route('admin.pendaftaran.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-emerald-600 bg-emerald-50 rounded-lg hover:bg-emerald-100 border border-emerald-200 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        + Tambah Pendaftar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ── LOGIC JAVASCRIPT CHART.JS TO RENDER GRAPHS ── -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Parsing Data Penampung dari Laravel Controller
        const dataBulananGlobal = @json(array_values($dataBulanan));
        const dataSDIT = @json(array_values($dataJenjang['SDIT'] ?? array_fill(1, 12, 0)));

        // Parsing Data Status (Pie Chart)
        const grafikStatusRaw = @json($grafikStatus);
        const labelStatus = grafikStatusRaw.map(item => item.status ? item.status.toUpperCase() : 'UNKNOWN');
        const jumlahStatus = grafikStatusRaw.map(item => item.total);

        const labelBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // 2. Render Grafik Gabungan Tren Bulanan & Jenjang (Chart 1)
        const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctxBulanan, {
            type: 'bar',
            data: {
                labels: labelBulan,
                datasets: [{
                        label: 'Tren Total Pendaftar',
                        data: dataBulananGlobal,
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        type: 'line',
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'SDIT',
                        data: dataSDIT,
                        backgroundColor: '#d1fae5',
                        borderColor: '#10b981',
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
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b', '#64748b', '#3b82f6', '#94a3b8'],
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
@endsection