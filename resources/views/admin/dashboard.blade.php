@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">📊 Dashboard Admin PPDB</h4>
        <small class="text-muted">SD IT NURUL UMMAH TIGO JANGKO | Tahun Ajaran 2026/2027</small>
    </div>
    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-primary">
        <i class="bi bi-people me-1"></i> Kelola Pendaftar
    </a>
</div>

{{-- ── SECTION 1: STATISTIK KARTU UTAMA ── --}}
<div class="row mb-4">
    @php
    $cards = [
        ['label' => 'Total Pendaftar', 'value' => $stats['total_pendaftar'], 'icon' => 'people', 'color' => '#1a6b3a', 'bg' => '#d6eaf8'],
        ['label' => 'Lulus Seleksi',   'value' => $stats['total_lulus'],     'icon' => 'trophy',  'color' => '#148f77', 'bg' => '#d5f5e3'],
        ['label' => 'Tidak Lulus',     'value' => $stats['total_tidak_lulus'],'icon' => 'x-circle','color' => '#c0392b', 'bg' => '#fadbd8'],
        ['label' => 'Sedang Review',   'value' => $stats['menunggu_verifikasi'],'icon'=>'hourglass','color' => '#d68910','bg' => '#fef9e7'],
        ['label' => 'Bayar Menunggu',  'value' => $stats['pembayaran_menunggu'],'icon'=>'credit-card','color'=>'#6c3483','bg'=>'#e8daef'],
        ['label' => 'Total User',      'value' => $stats['total_user'],      'icon' => 'person',  'color' => '#117a65', 'bg' => '#d1f2eb'],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm" style="background: {{ $card['bg'] }}">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small mb-1">{{ $card['label'] }}</h6>
                    <h3 class="mb-0 fw-bold" style="color: {{ $card['color'] }}">{{ $card['value'] }}</h3>
                </div>
                <div class="fs-1" style="color: {{ $card['color'] }}">
                    <i class="bi bi-{{ $card['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── GRAFIK PENDAFTARAN ── --}}
<div class="row g-3 mb-4">

    {{-- Grafik Bar: Pendaftaran per Bulan --}}
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">
                        <i class="bi bi-bar-chart me-2"></i>
                        Grafik Pendaftaran per Bulan
                    </h6>
                    <small class="text-muted fw-normal">Tahun {{ date('Y') }}</small>
                </div>
            </div>
            <div class="card-body">
                <canvas id="chartBulanan" height="120"></canvas>
            </div>
        </div>
    </div>

    {{-- Grafik Donut: Status Pendaftar --}}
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
                    @foreach($grafikStatus as $st)
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="width:10px;height:10px;border-radius:50%;display:inline-block;
                            background:{{ ['draft'=>'#9ca3af','submitted'=>'#0d6efd','lulus'=>'#1a6b3a','tidak_lulus'=>'#dc3545'][$st->status] ?? '#aaa' }}">
                        </span>
                        <span>{{ ucfirst($st->status) }}: <strong>{{ $st->total }}</strong></span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Chart.js — taruh di @push('scripts') --}}
@push('scripts')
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
            data: [{{ implode(',', array_values($dataBulanan)) }}],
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
@php
    $statusLabels = $grafikStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray();
    $statusData   = $grafikStatus->pluck('total')->toArray();
    $statusColors = $grafikStatus->pluck('status')->map(fn($s) => match($s) {
        'draft'       => '#9ca3af',
        'submitted'   => '#0d6efd',
        'lulus'       => '#1a6b3a',
        'tidak_lulus' => '#dc3545',
        default       => '#aaa',
    })->toArray();
@endphp
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($statusLabels) !!},
        datasets: [{
            data: {!! json_encode($statusData) !!},
            backgroundColor: {!! json_encode($statusColors) !!},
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
@endpush


{{-- ── SECTION 3: REKAP JENJANG & DAFTAR TERBARU ── --}}
<div class="row mb-4">
    {{-- Statistik Per Jenjang Sekolah --}}
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-white">🏫 Pendaftar Per Jenjang</h6>
            </div>
            <div class="card-body">
                @foreach($perJenjang as $jenjang => $item)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-secondary">{{ $jenjang }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:120px; background:#e9ecef; border-radius:4px; height:8px">
                            <div style="width:{{ $stats['total_pendaftar'] > 0 ? (($item->total / $stats['total_pendaftar']) * 100) : 0 }}%; background:#1a6b3a; height:8px; border-radius:4px"></div>
                        </div>
                        <span class="badge" style="background:#1a6b3a">{{ $item->total }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Tabel Pendaftar Terbaru --}}
    <div class="col-md-8 mb-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-white">📝 Calon Siswa Baru Terkini</h6>
                <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-sm btn-outline-primary text-decoration-none">Lihat Semua</a>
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
                            {{-- Diubah pendaftaranTerbaru agar sinkron dengan Controller bawaan kamu --}}
                            @forelse($pendaftaranTerbaru as $p)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $p->nama_siswa }}</div>
                                    <small class="text-muted">{{ $p->nomor_pendaftaran }}</small>
                                </td>
                                <td><span class="badge bg-secondary px-2.5 py-1.5">{{ $p->jenjang }}</span></td>
                                <td>
                                    <div class="text-dark">{{ $p->nama_ayah }}</div>
                                    <small class="text-muted">{{ $p->no_hp_ortu }}</small>
                                </td>
                                <td><span class="status-{{ $p->status }}">{{ method_exists($p, 'labelStatus') ? $p->labelStatus() : ucfirst($p->status) }}</span></td>
                                <td class="text-center">
                                    <a href="{{ route('admin.pendaftaran.show', $p) }}" class="btn btn-sm btn-outline-primary btn-icon rounded-circle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar yang masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── LOGIC JAVASCRIPT CHART.JS TO RENDER GRAPHS ── --}}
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
@endsection
