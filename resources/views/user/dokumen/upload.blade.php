@extends('layouts.app')
@section('title', 'Upload Dokumen')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0"><i class="bi bi-folder-fill me-2"></i>Upload Dokumen Pendaftaran</h5>
        <small class="text-muted">
            {{ $pendaftaran->jenjang }} — {{ $pendaftaran->nama_siswa }}
            <span class="badge bg-secondary ms-1">#{{ $pendaftaran->nomor_pendaftaran }}</span>
        </small>
    </div>
    <a href="{{ route('user.pendaftaran.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- ── Progress Kelengkapan Dokumen ── --}}
@php
    $totalWajib   = $kelengkapan['total_wajib'];
    $totalSelesai = $kelengkapan['total_selesai'];
    $persen       = $totalWajib > 0 ? round(($totalSelesai / $totalWajib) * 100) : 0;
@endphp

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-semibold" style="font-size:.9rem">
                Kelengkapan Dokumen Wajib
            </span>
            <span class="fw-bold" style="color: {{ $kelengkapan['lengkap'] ? '#148f77' : '#e67e22' }}">
                {{ $totalSelesai }} / {{ $totalWajib }} dokumen diterima
            </span>
        </div>
        <div class="progress" style="height: 10px; border-radius: 10px;">
            <div class="progress-bar" role="progressbar"
                 style="width: {{ $persen }}%;
                        background: {{ $kelengkapan['lengkap'] ? '#148f77' : '#e67e22' }};
                        border-radius: 10px;"
                 aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
            </div>
        </div>
        @if($kelengkapan['lengkap'])
            <div class="alert alert-success mt-3 mb-0 py-2">
                <i class="bi bi-check-circle-fill me-1"></i>
                <strong>Semua dokumen wajib sudah diterima!</strong>
                Proses verifikasi berkas Anda sudah lengkap.
            </div>
        @else
            <p class="text-muted mt-2 mb-0" style="font-size: .82rem;">
                <i class="bi bi-info-circle me-1"></i>
                Upload semua dokumen wajib untuk melengkapi proses pendaftaran.
                Dokumen yang ditolak harap diupload ulang.
            </p>
        @endif
    </div>
</div>

{{-- ── Daftar Dokumen per Jenis ── --}}
<div class="row g-3">
    @foreach($kelengkapan['detail'] as $jenisKey => $item)
    @php
        $info   = $item['info'];
        $dokumen= $item['dokumen'];
        $status = $item['status'];   // belum_upload / menunggu / diterima / ditolak

        // Warna & teks status
        $statusConfig = match($status) {
            'diterima'     => ['bg' => '#d5f5e3', 'color' => '#148f77', 'icon' => 'bi-check-circle-fill', 'teks' => 'Diterima'],
            'ditolak'      => ['bg' => '#fadbd8', 'color' => '#c0392b', 'icon' => 'bi-x-circle-fill',     'teks' => 'Ditolak — Upload Ulang'],
            'menunggu'     => ['bg' => '#fef9e7', 'color' => '#e67e22', 'icon' => 'bi-hourglass-split',   'teks' => 'Menunggu Verifikasi'],
            default        => ['bg' => '#f0f4f8', 'color' => '#6c757d', 'icon' => 'bi-cloud-upload',      'teks' => 'Belum Diupload'],
        };

        $borderColor = match($status) {
            'diterima' => '#148f77',
            'ditolak'  => '#e74c3c',
            'menunggu' => '#e67e22',
            default    => '#dee2e6',
        };
    @endphp

    <div class="col-md-6">
        <div class="card h-100" style="border-left: 4px solid {{ $borderColor }};">
            <div class="card-body">

                {{-- Header: Ikon + Nama Dokumen + Status --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:38px;height:38px;border-radius:10px;
                                    background:{{ $statusConfig['bg'] }};
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="bi {{ $info['icon'] }}"
                               style="color:{{ $statusConfig['color'] }};font-size:1.1rem"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem">
                                {{ $info['label'] }}
                                @if($info['opsional'])
                                    <span class="badge bg-secondary ms-1" style="font-size:.65rem">Opsional</span>
                                @else
                                    <span class="badge" style="background:#e8f4fd;color:#1a6b3a;font-size:.65rem">Wajib</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $info['info'] }}</small>
                        </div>
                    </div>
                </div>

                {{-- Status Badge --}}
                <div class="mb-3">
                    <span style="display:inline-flex;align-items:center;gap:5px;
                                 background:{{ $statusConfig['bg'] }};
                                 color:{{ $statusConfig['color'] }};
                                 padding:4px 12px;border-radius:20px;font-size:.8rem;font-weight:600">
                        <i class="bi {{ $statusConfig['icon'] }}"></i>
                        {{ $statusConfig['teks'] }}
                    </span>
                </div>

                {{-- Info Dokumen yang Ada --}}
                @if($dokumen)
                <div class="mb-3 p-2 rounded" style="background:#f8fafc;border:1px solid #e0e8f0">
                    <div style="font-size:.8rem;color:#555">
                        <i class="bi bi-file-earmark me-1"></i>
                        {{ $dokumen->nama_file_asli }}
                        <span class="ms-2 text-muted">({{ $dokumen->ukuranFormat() }})</span>
                    </div>
                    <div style="font-size:.75rem;color:#888;margin-top:2px">
                        Diupload: {{ $dokumen->created_at->format('d M Y, H:i') }}
                    </div>

                    {{-- Catatan penolakan --}}
                    @if($status === 'ditolak' && $dokumen->keterangan)
                    <div class="mt-2 p-2 rounded" style="background:#fff5f5;border:1px solid #fcc">
                        <small style="color:#c0392b">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <strong>Alasan ditolak:</strong> {{ $dokumen->keterangan }}
                        </small>
                    </div>
                    @endif

                    {{-- Tombol lihat & hapus --}}
                    <div class="mt-2 d-flex gap-2">
                        <a href="{{ $dokumen->urlFile() }}" target="_blank"
                           class="btn btn-sm btn-outline-primary" style="font-size:.78rem">
                            <i class="bi bi-eye me-1"></i> Lihat File
                        </a>
                        @if($status !== 'diterima')
                        <form action="{{ route('user.dokumen.destroy', [$pendaftaran, $dokumen]) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" style="font-size:.78rem">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Form Upload (tampil jika belum ada / ditolak) --}}
                @if($status !== 'diterima')
                <form action="{{ route('user.dokumen.upload', $pendaftaran) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis_dokumen" value="{{ $jenisKey }}">

                    <div class="mb-2">
                        <label class="form-label" style="font-size:.82rem">
                            {{ $status === 'ditolak' ? 'Upload Ulang Dokumen' : 'Pilih File' }}
                            <span class="text-muted">(JPG/PNG/PDF, maks 2MB)</span>
                        </label>
                        <input type="file"
                               name="file"
                               class="form-control form-control-sm @error('file') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.pdf"
                               required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"
                            class="btn btn-sm w-100"
                            style="background:#1a6b3a;color:#fff;font-size:.82rem">
                        <i class="bi bi-cloud-upload me-1"></i>
                        {{ $status === 'ditolak' ? 'Upload Ulang' : 'Upload Dokumen' }}
                    </button>
                </form>
                @else
                {{-- Dokumen sudah diterima, tampilkan checkmark --}}
                <div class="text-center py-2" style="color:#148f77;font-size:.85rem">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Dokumen telah diverifikasi dan diterima
                </div>
                @endif

            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Navigasi Lanjut --}}
<div class="mt-4 d-flex justify-content-between">
    <a href="{{ route('user.pembayaran.show', $pendaftaran) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Ke Pembayaran
    </a>
    <a href="{{ route('user.pendaftaran.status', $pendaftaran) }}" class="btn btn-primary">
        Lihat Status <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

@endsection
