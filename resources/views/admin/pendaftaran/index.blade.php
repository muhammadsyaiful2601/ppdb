@extends('layouts.app')
@section('title', 'Data Pendaftar')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Data Pendaftar PPDB</h5>
      
        </a>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Cari Nama / No. Pendaftaran</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Ketik nama atau nomor...">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Jenjang</label>
                <select name="jenjang" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach(['SDIT'] as $j)
                    <option value="{{ $j }}" {{ request('jenjang') === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="review" {{ request('status') === 'review' ? 'selected' : '' }}>Review</option>
                    <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="tidak_lulus" {{ request('status') === 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Siswa</th>
                        <th>Jenjang</th>
                        <th>Orang Tua / WA</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $i => $p)
                    <tr>
                        <td class="text-muted">{{ $pendaftarans->firstItem() + $i }}</td>
                        <td><small class="font-monospace">{{ $p->nomor_pendaftaran }}</small></td>
                        <td>
                            <div class="fw-semibold">{{ $p->nama_siswa }}</div>
                            <small class="text-muted">{{ $p->umurSiswa() }} tahun | {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                        </td>
                        <td><span class="badge bg-primary">{{ $p->jenjang }}</span></td>
                        <td>
                            <div>{{ $p->nama_ayah }}</div>
                            <small><a href="https://wa.me/{{ $p->no_hp_ortu }}" target="_blank" class="text-success">
                                <i class="bi bi-whatsapp"></i> {{ $p->no_hp_ortu }}
                            </a></small>
                        </td>
                        <td>
                            @if($p->pembayaran)
                                @if($p->pembayaran->status_verifikasi === 'diterima')
                                    <span class="badge bg-success">✓ Diterima</span>
                                @elseif($p->pembayaran->status_verifikasi === 'ditolak')
                                    <span class="badge bg-danger">✗ Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Belum Upload</span>
                            @endif
                        </td>
                        <td><span class="status-{{ $p->status }}">{{ $p->labelStatus() }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.pendaftaran.show', $p) }}" class="btn btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.notifikasi.create', $p) }}" class="btn btn-outline-warning" title="Kirim Notifikasi">
                                    <i class="bi bi-bell"></i>
                                </a>
                                <form action="{{ route('admin.pendaftaran.destroy', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus data {{ $p->nama_siswa }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:.5rem"></i>
                            Tidak ada data yang cocok dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($pendaftarans->hasPages())
    <div class="card-footer">
        {{ $pendaftarans->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
