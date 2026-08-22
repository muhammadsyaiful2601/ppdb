@extends('layouts.app')
@section('title', 'Preview Pendaftaran')

@push('styles')
<style>
    .preview-section {
        background: #fff; border: 0.5px solid #e0e8f0;
        border-radius: 12px; overflow: hidden; margin-bottom: 1rem;
    }
    .preview-head {
        background: #f8fafc; border-bottom: 1px solid #e0e8f0;
        padding: 12px 18px; font-size: .88rem; font-weight: 600;
        color: #1a6b3a; display: flex; align-items: center; gap: 7px;
    }
    .preview-body { padding: 16px 18px; }
    .preview-row {
        display: flex; padding: 7px 0;
        border-bottom: 1px solid #f0f4f8; font-size: .85rem;
    }
    .preview-row:last-child { border-bottom: none; }
    .preview-label { width: 42%; color: #6c757d; flex-shrink: 0; }
    .preview-value { flex: 1; font-weight: 500; color: #1a1a2e; }
    .dokumen-item {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 0; border-bottom: 1px solid #f0f4f8;
        font-size: .85rem;
    }
    .dokumen-item:last-child { border-bottom: none; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">
            <i class="bi bi-eye me-2" style="color:#1a6b3a"></i>
            Preview Pendaftaran
        </h5>
        <small class="text-muted">
            Periksa kembali data sebelum mengirim pendaftaran
        </small>
    </div>
    <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}"
       class="btn btn-sm btn-outline-warning">
        <i class="bi bi-pencil me-1"></i> Edit Data
    </a>
</div>

{{-- Banner peringatan --}}
<div class="alert py-2 mb-3"
     style="background:#fff8e1;border:1px solid #f39c12;border-radius:10px;font-size:.83rem">
    <i class="bi bi-exclamation-triangle me-1" style="color:#f39c12"></i>
    <strong>Perhatian:</strong> Setelah dikirim, data pendaftaran
    <strong>tidak dapat diubah lagi</strong>. Periksa kembali semua data sebelum
    menekan tombol Kirim.
</div>

{{-- Data Calon Siswa --}}
<div class="preview-section">
    <div class="preview-head">
        <i class="bi bi-person-fill"></i> Data Calon Siswa
    </div>
    <div class="preview-body">
        <div class="preview-row">
            <span class="preview-label">Nama Lengkap</span>
            <span class="preview-value">{{ $pendaftaran->nama_siswa }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Jenis Kelamin</span>
            <span class="preview-value">
                {{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
            </span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Tanggal Lahir</span>
            <span class="preview-value">
                {{ $pendaftaran->tanggal_lahir?->format('d F Y') }}
            </span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Tempat Lahir</span>
            <span class="preview-value">{{ $pendaftaran->tempat_lahir ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Agama</span>
            <span class="preview-value">{{ $pendaftaran->agama ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Jenjang Dipilih</span>
            <span class="preview-value">
                <span class="badge" style="background:#1a6b3a">
                    {{ $pendaftaran->jenjang }}
                </span>
            </span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Asal Sekolah</span>
            <span class="preview-value">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Alamat</span>
            <span class="preview-value">{{ $pendaftaran->alamat ?? '-' }}</span>
        </div>
    </div>
</div>

{{-- Data Orang Tua --}}
<div class="preview-section">
    <div class="preview-head">
        <i class="bi bi-people-fill"></i> Data Orang Tua / Wali
    </div>
    <div class="preview-body">
        <div class="preview-row">
            <span class="preview-label">Nama Ayah</span>
            <span class="preview-value">{{ $pendaftaran->nama_ayah ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Nama Ibu</span>
            <span class="preview-value">{{ $pendaftaran->nama_ibu ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Pekerjaan Ayah</span>
            <span class="preview-value">{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">Pekerjaan Ibu</span>
            <span class="preview-value">{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</span>
        </div>
        <div class="preview-row">
            <span class="preview-label">No. HP / WA</span>
            <span class="preview-value">{{ $pendaftaran->no_hp_ortu }}</span>
        </div>
    </div>
</div>

{{-- Berkas Dokumen --}}
<div class="preview-section">
    <div class="preview-head">
        <i class="bi bi-folder-fill"></i> Berkas yang Diupload
    </div>
    <div class="preview-body">
        @forelse($pendaftaran->dokumens as $dok)
        <div class="dokumen-item">
            <i class="bi bi-file-earmark-check"
               style="color:#1a6b3a;font-size:1.1rem;flex-shrink:0"></i>
            <div>
                <div style="font-weight:500">
                    {{ ucfirst(str_replace('_', ' ', $dok->jenis_dokumen)) }}
                </div>
                <div style="font-size:.75rem;color:#6c757d">
                    {{ $dok->nama_file_asli }}
                </div>
            </div>
            <span class="badge ms-auto" style="background:#e8f5ee;color:#1a6b3a;font-size:.7rem">
                Terupload
            </span>
        </div>
        @empty
        <div class="text-center py-3 text-muted" style="font-size:.85rem">
            <i class="bi bi-exclamation-triangle text-warning me-1"></i>
            Belum ada berkas yang diupload.
            <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}">Upload sekarang</a>
        </div>
        @endforelse
    </div>
</div>

{{-- Tombol Aksi --}}
<div class="row g-2 mt-2">
    <div class="col-6">
        <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}"
           class="btn btn-outline-warning w-100"
           style="border-radius:10px;font-weight:600;padding:11px">
            <i class="bi bi-pencil me-1"></i> Edit Data
        </a>
    </div>
    <div class="col-6">
        <button type="button"
                class="btn btn-success w-100"
                style="border-radius:10px;font-weight:600;padding:11px"
                onclick="konfirmasiKirim()">
            <i class="bi bi-send me-1"></i> Kirim Pendaftaran
        </button>
    </div>
</div>

{{-- Modal Konfirmasi Kirim --}}
<div class="modal fade" id="modalKirim" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:none">
            <div class="modal-body text-center p-4">
                <div style="font-size:3rem;margin-bottom:12px">📤</div>
                <h5 style="font-weight:700;margin-bottom:8px">Kirim Pendaftaran?</h5>
                <p style="color:#6c757d;font-size:.9rem">
                    Setelah dikirim, data tidak dapat diubah lagi.<br>
                    Pastikan semua data sudah benar.
                </p>
                <div class="d-flex gap-2 justify-content-center mt-3">
                    <button class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Periksa Lagi</button>
                    <form action="{{ route('user.pendaftaran.submit', $pendaftaran) }}"
                          method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm px-4">
                            <i class="bi bi-send me-1"></i> Ya, Kirim Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function konfirmasiKirim() {
    new bootstrap.Modal(document.getElementById('modalKirim')).show();
}
</script>
@endpush
@endsection
 