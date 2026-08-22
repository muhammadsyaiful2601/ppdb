@extends('layouts.app')
@section('title', 'Dashboard Kepala Sekolah')

@push('styles')
<style>
    .stat-card {
        border-radius: 14px;
        padding: 20px 24px;
        border: 0.5px solid #e0e8f0;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }
    .stat-num   { font-size: 2.2rem; font-weight: 700; line-height: 1.1; }
    .stat-label { font-size: .82rem; color: #6c757d; margin-top: 4px; }
    .stat-icon  { width: 44px; height: 44px; border-radius: 10px;
                  display: flex; align-items: center; justify-content: center;
                  font-size: 1.3rem; }
    .rekap-card { border-radius: 12px; border: 0.5px solid #e0e8f0; overflow: hidden; }
    .rekap-header { padding: 12px 20px; font-weight: 600; font-size: .88rem;
                    background: #f8fafc; border-bottom: 1px solid #e0e8f0; }
    .readonly-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: #f0f9f5; border: 1px solid #148f77;
        color: #148f77; font-size: .75rem; font-weight: 600;
        padding: 3px 10px; border-radius: 20px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h5 class="mb-1">
            <i class="bi bi-bar-chart-line me-2" style="color:#1a6b3a"></i>
            Dashboard Monitoring PPDB
        </h5>
        <small class="text-muted">SD IT NURUL UMMAH TIGO JANGKO — Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="readonly-badge">
            <i class="bi bi-eye"></i> Mode Monitoring
        </span>
        {{-- Export Excel --}}
        <a href="{{ route('kepala_sekolah.export') }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

{{-- Statistik Utama --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-num" style="color:#1a6b3a">
                        {{ $statistik['total'] }}
                    </div>
                    <div class="stat-label">Total Pendaftar</div>
                </div>
                <div class="stat-icon" style="background:#e8f8f0">
                    <i class="bi bi-people-fill" style="color:#1a6b3a"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-num" style="color:#148f77">
                        {{ $statistik['lulus'] }}
                    </div>
                    <div class="stat-label">Dinyatakan Lulus</div>
                </div>
                <div class="stat-icon" style="background:#e8f8f5">
                    <i class="bi bi-patch-check-fill" style="color:#148f77"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-num" style="color:#f39c12">
                        {{ $statistik['proses'] }}
                    </div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
                <div class="stat-icon" style="background:#fff8e1">
                    <i class="bi bi-hourglass-split" style="color:#f39c12"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-num" style="color:#e74c3c">
                        {{ $statistik['tidak_lulus'] }}
                    </div>
                    <div class="stat-label">Tidak Lulus</div>
                </div>
                <div class="stat-icon" style="background:#fdecea">
                    <i class="bi bi-x-circle-fill" style="color:#e74c3c"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Pendaftaran --}}
<div class="row g-3 mb-4">

    {{-- Grafik Bar: Pendaftaran per Bulan --}}
    <div class="col-md-8">
        <div class="rekap-card h-100">
            <div class="rekap-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart me-1"></i> Grafik Pendaftaran per Bulan</span>
                <small class="text-muted fw-normal">Tahun {{ date('Y') }}</small>
            </div>
            <div class="p-3">
                <canvas id="chartBulanan" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Grafik Donut: Status Pendaftar --}}
    <div class="col-md-4">
        <div class="rekap-card h-100">
            <div class="rekap-header">
                <i class="bi bi-pie-chart me-1"></i> Proporsi Status Pendaftar
            </div>
            <div class="p-3 d-flex flex-column align-items-center justify-content-center">
                <canvas id="chartStatus" height="170"></canvas>
                <div class="mt-3 w-100" style="font-size:.78rem">
                    @forelse($grafikStatus as $st)
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="d-flex align-items-center gap-2">
                            <span style="width:10px;height:10px;border-radius:50%;display:inline-block;
                                background:{{ ['draft'=>'#9ca3af','submitted'=>'#0d6efd','review'=>'#f39c12','lulus'=>'#1a6b3a','tidak_lulus'=>'#dc3545'][$st->status] ?? '#aaa' }}">
                            </span>
                            {{ ucfirst(str_replace('_',' ', $st->status)) }}
                        </span>
                        <strong>{{ $st->total }}</strong>
                    </div>
                    @empty
                    <div class="text-muted text-center">Belum ada data.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Rekap per Jenjang --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="rekap-card">
            <div class="rekap-header">
                <i class="bi bi-table me-1"></i> Rekap Pendaftaran per Jenjang
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.88rem">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th>Jenjang</th>
                            <th class="text-center">Total Daftar</th>
                            <th class="text-center">Lulus</th>
                            <th class="text-center">Tidak Lulus</th>
                            <th class="text-center">Proses</th>
                            <th class="text-center">Draft</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(['SDIT'] as $j)
                        @php
                            $data   = $perJenjang[$j] ?? collect();
                            $total  = $data->sum('total');
                            $lulus  = $data->where('status','lulus')->sum('total');
                            $tl     = $data->where('status','tidak_lulus')->sum('total');
                            $proses = $data->whereNotIn('status',['lulus','tidak_lulus','draft'])->sum('total');
                            $draft  = $data->where('status','draft')->sum('total');
                        @endphp
                        <tr>
                            <td>
                                <span class="badge"
                                      style="background:#1a6b3a">
                                    {{ $j }}
                                </span>
                            </td>
                            <td class="text-center fw-semibold">{{ $total }}</td>
                            <td class="text-center text-success">{{ $lulus }}</td>
                            <td class="text-center text-danger">{{ $tl }}</td>
                            <td class="text-center text-warning">{{ $proses }}</td>
                            <td class="text-center text-muted">{{ $draft }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot style="background:#f8fafc">
                        <tr>
                            <td class="fw-bold">Total</td>
                            <td class="text-center fw-bold">{{ $statistik['total'] }}</td>
                            <td class="text-center fw-bold text-success">{{ $statistik['lulus'] }}</td>
                            <td class="text-center fw-bold text-danger">{{ $statistik['tidak_lulus'] }}</td>
                            <td class="text-center fw-bold text-warning">{{ $statistik['proses'] }}</td>
                            <td class="text-center fw-bold text-muted">{{ $statistik['draft'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Status PPDB per Jenjang --}}
    <div class="col-md-4">
        <div class="rekap-card h-100">
            <div class="rekap-header">
                <i class="bi bi-gear me-1"></i> Status PPDB per Jenjang
            </div>
            <div class="p-3">
                @foreach(['SDIT'] as $j)
                @php $pen = $pengaturans[$j] ?? null; @endphp
                <div class="d-flex justify-content-between align-items-center py-2
                            {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <div style="font-size:.85rem;font-weight:600">{{ $j }}</div>
                        @if($pen)
                        <div style="font-size:.75rem;color:#6c757d">
                            Biaya: Rp {{ number_format($pen->biaya_pendaftaran,0,',','.') }}
                        </div>
                        @endif
                    </div>
                    @if($pen)
                    <span class="badge" style="background:{{ $pen->is_aktif?'#1a6b3a':'#6c757d' }}">
                        {{ $pen->is_aktif ? 'Dibuka' : 'Ditutup' }}
                    </span>
                    @else
                    <span class="badge bg-secondary">Belum diatur</span>
                    @endif
                </div>
                @endforeach

                <div class="mt-3 pt-2 border-top text-center">
                    <a href="{{ route('kepala_sekolah.pendaftar') }}"
                       class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-list-ul me-1"></i> Lihat Semua Pendaftar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Info read-only --}}
<div class="alert" style="background:#f0f9f5;border:1px solid #148f77;border-radius:10px;font-size:.83rem">
    <i class="bi bi-info-circle-fill me-2" style="color:#148f77"></i>
    <strong>Mode Monitoring:</strong> Anda login sebagai Kepala Sekolah.
    Anda dapat memantau data dan mengunduh laporan, namun tidak dapat mengubah atau menghapus data pendaftar.
    Untuk perubahan data, hubungi panitia PPDB.
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bulanLabel = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    const dataBulanan = @json(array_values($dataBulanan));

    const statusRaw   = @json($grafikStatus);
    const statusColor = { draft:'#9ca3af', submitted:'#0d6efd', review:'#f39c12', lulus:'#1a6b3a', tidak_lulus:'#dc3545' };
    const statusLabels = statusRaw.map(s => s.status.replace('_',' ').replace(/\b\w/g, c => c.toUpperCase()));
    const statusData   = statusRaw.map(s => s.total);
    const statusColors = statusRaw.map(s => statusColor[s.status] || '#adb5bd');

    // ── Chart 1: Bar — Pendaftaran per Bulan ──
    new Chart(document.getElementById('chartBulanan'), {
        type: 'bar',
        data: {
            labels: bulanLabel,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: dataBulanan,
                backgroundColor: 'rgba(26,107,58,.7)',
                borderColor: '#1a6b3a',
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

    // ── Chart 2: Donut — Status Pendaftar ──
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: statusLabels.length ? statusLabels : ['Belum Ada Data'],
            datasets: [{
                data: statusData.length ? statusData : [0],
                backgroundColor: statusColors.length ? statusColors : ['#e9ecef'],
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
@endpush

@endsection
