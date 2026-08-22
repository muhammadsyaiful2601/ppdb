@extends('layouts.app')
@section('title', 'Data Pendaftar')

@push('styles')
{{-- CSS SAMA PERSIS dengan admin di atas --}}
<style>
    /* ... salin semua CSS yang sama dari admin di atas ... */
    .page-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1.25rem; }
    .filter-card { background:#fff; border:0.5px solid #e0e8f0; border-radius:12px; padding:16px 20px; margin-bottom:1rem; }
    .table-card  { background:#fff; border:0.5px solid #e0e8f0; border-radius:12px; overflow:hidden; }
    .table-card-header { display:flex; justify-content:space-between; align-items:center; padding:14px 20px; background:#f8fafc; border-bottom:1px solid #e0e8f0; }
    .table-card-header .title { font-size:.92rem; font-weight:600; color:#1a6b3a; display:flex; align-items:center; gap:7px; }
    .table-card-header .total-badge { background:#e8f5ee; color:#1a6b3a; font-size:.75rem; font-weight:600; padding:2px 10px; border-radius:20px; }
    .tbl { font-size:.84rem; }
    .tbl thead th { background:#f8fafc; font-weight:600; font-size:.8rem; color:#4a5568; border-bottom:1.5px solid #e0e8f0; padding:10px 14px; white-space:nowrap; }
    .tbl tbody td { padding:10px 14px; vertical-align:middle; border-bottom:1px solid #f0f4f0; color:#2d3748; }
    .tbl tbody tr:last-child td { border-bottom:none; }
    .tbl tbody tr:hover { background:#f8fffe; }
    .status-pill { display:inline-block; padding:3px 10px; border-radius:20px; font-size:.73rem; font-weight:600; white-space:nowrap; }
    .sp-draft       { background:#f1f5f9; color:#475569; }
    .sp-submitted   { background:#dbeafe; color:#1e40af; }
    .sp-lulus       { background:#d5f5e3; color:#0a6640; }
    .sp-tidak_lulus { background:#fadbd8; color:#a93226; }
    .pay-pill { font-size:.72rem; font-weight:600; padding:2px 8px; border-radius:10px; }
    .pay-ok   { background:#d5f5e3; color:#0a6640; }
    .pay-wait { background:#fef3c7; color:#92400e; }
    .pay-no   { background:#f1f5f9; color:#6c757d; }
    .empty-state { text-align:center; padding:48px 0; color:#9ca3af; }
    .empty-state i { font-size:2.2rem; display:block; margin-bottom:10px; }
    .readonly-info { background:#f0f9f5; border:1px solid #a8d5be; border-radius:8px; padding:8px 14px; font-size:.78rem; color:#1a6b3a; margin-bottom:1rem; }
</style>
@endpush

@section('content')

{{-- ── Page Header ── --}}
<div class="page-header">
    <div>
        <h5 class="mb-1">
            <i class="bi bi-people me-2" style="color:#1a6b3a"></i>
            Data Pendaftar PPDB
        </h5>
        <small class="text-muted">Tampilan monitoring — Kepala Sekolah</small>
    </div>
    {{-- Hanya Export Excel, tidak ada Export PDF --}}
    <div class="d-flex gap-2">
        <a href="{{ route('kepala_sekolah.export', request()->query()) }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

{{-- Info read-only --}}
<div class="readonly-info">
    <i class="bi bi-eye me-1"></i>
    <strong>Mode Monitoring:</strong> Anda hanya dapat melihat dan mengunduh data.
    Untuk verifikasi atau perubahan data, hubungi panitia PPDB.
</div>

{{-- ── Filter (SAMA dengan admin) ── --}}
<div class="filter-card">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label" style="font-size:.78rem;font-weight:600;color:#555">
                Cari Nama / No. Pendaftaran
            </label>
            <input type="text" name="search"
                   class="form-control form-control-sm"
                   value="{{ request('search') }}"
                   placeholder="Ketik nama atau nomor...">
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.78rem;font-weight:600;color:#555">Jenjang</label>
            <select name="jenjang" class="form-select form-select-sm">
                <option value="">Semua Jenjang</option>
                @foreach(['SDIT'] as $j)
                <option value="{{ $j }}" {{ request('jenjang')===$j?'selected':'' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.78rem;font-weight:600;color:#555">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['draft'=>'Draft','submitted'=>'Terkirim','lulus'=>'Lulus','tidak_lulus'=>'Tidak Lulus'] as $v=>$l)
                <option value="{{ $v }}" {{ request('status')===$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.78rem;opacity:0">Filter</label>
            <button type="submit" class="btn btn-primary btn-sm w-100">
                <i class="bi bi-search me-1"></i> Filter
            </button>
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:.78rem;opacity:0">Reset</label>
            <a href="{{ route('kepala_sekolah.pendaftar') }}"
               class="btn btn-outline-secondary btn-sm w-100">Reset</a>
        </div>
    </form>
</div>

{{-- ── Tabel (HAMPIR SAMA dengan admin, tapi tanpa kolom Aksi) ── --}}
<div class="table-card">
    <div class="table-card-header">
        <div class="title">
            <i class="bi bi-table"></i>
            Daftar Pendaftar
            <span class="total-badge">{{ $pendaftarans->total() }} data</span>
        </div>
        <div style="font-size:.78rem;color:#6c757d">
            @if(request('jenjang') || request('status') || request('search'))
                Hasil filter
            @else
                Semua pendaftar
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table tbl mb-0">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Siswa</th>
                    <th>Jenjang</th>
                    <th>Orang Tua / WA</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    {{-- TIDAK ADA kolom Aksi untuk Kepala Sekolah --}}
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $pdft)
                <tr>
                    <td>{{ $pendaftarans->firstItem() + $loop->index }}</td>
                    <td>
                        <span style="font-size:.78rem;font-weight:600;color:#1a6b3a">
                            {{ $pdft->nomor_pendaftaran }}
                        </span>
                        <div style="font-size:.72rem;color:#9ca3af">
                            {{ $pdft->created_at->format('d M Y') }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:500">{{ $pdft->nama_siswa }}</div>
                        <div style="font-size:.75rem;color:#6c757d">
                            {{ $pdft->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            &middot; {{ $pdft->tanggal_lahir?->format('d/m/Y') }}
                        </div>
                    </td>
                    <td>
                        @php $jColor = ['SDIT'=>'#1a6b3a']; @endphp
                        <span class="badge"
                              style="background:{{ $jColor[$pdft->jenjang] ?? '#555' }}">
                            {{ $pdft->jenjang }}
                        </span>
                    </td>
                    <td>
                        <div style="font-size:.83rem">{{ $pdft->user->name ?? '-' }}</div>
                        <div style="font-size:.75rem;color:#6c757d">{{ $pdft->no_hp_ortu }}</div>
                    </td>
                    <td>
                        @if(!$pdft->pembayaran)
                            <span class="pay-pill pay-no">Belum upload</span>
                        @elseif($pdft->pembayaran->status_verifikasi === 'diterima')
                            <span class="pay-pill pay-ok">✓ Diterima</span>
                        @elseif($pdft->pembayaran->status_verifikasi === 'ditolak')
                            <span class="pay-pill" style="background:#fadbd8;color:#a93226">✗ Ditolak</span>
                        @else
                            <span class="pay-pill pay-wait">⏳ Menunggu</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $spClass = ['draft'=>'sp-draft','submitted'=>'sp-submitted','lulus'=>'sp-lulus','tidak_lulus'=>'sp-tidak_lulus'][$pdft->status] ?? '';
                            $spLabel = ['draft'=>'Draft','submitted'=>'Terkirim','lulus'=>'Lulus 🎉','tidak_lulus'=>'Tidak Lulus'][$pdft->status] ?? ucfirst($pdft->status);
                        @endphp
                        <span class="status-pill {{ $spClass }}">{{ $spLabel }}</span>
                    </td>
                    {{-- TIDAK ADA tombol aksi --}}
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            Tidak ada data yang cocok dengan filter.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftarans->hasPages())
    <div style="padding:12px 20px;background:#f8fafc;border-top:1px solid #e0e8f0">
        {{ $pendaftarans->links() }}
    </div>
    @endif
</div>

@endsection
