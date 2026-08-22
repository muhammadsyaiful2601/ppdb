@extends('layouts.app')
@section('title', 'Pengaturan Bank')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">🏦 Pengaturan Bank & Rekening Fleksibel</h4>
            <small class="text-muted">Kelola akun rekening resmi tujuan transfer biaya pendaftaran PPDB</small>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBank">
            <i class="bi bi-plus-circle me-1"></i> Tambah Bank
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 70px;">Urutan</th>
                            <th>Nama Bank</th>
                            <th>Nomor Rekening</th>
                            <th>Atas Nama</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banks as $b)
                            <tr>
                                <td class="ps-3 text-secondary font-monospace fw-semibold">#{{ $b->urutan }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $b->nama_bank }}</div>
                                    @if ($b->keterangan)
                                        <small class="text-muted d-block" style="font-size: 0.78rem;">{{ $b->keterangan }}</small>
                                    @endif
                                </td>
                                <td class="text-secondary font-monospace">{{ $b->nomor_rekening }}</td>
                                <td class="text-dark">{{ $b->atas_nama }}</td>
                                <td>
                                    @if ($b->is_aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.bank.destroy', $b) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus rekening bank ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="btn btn-sm btn-outline-warning rounded-circle me-1"
                                            data-bs-toggle="modal" data-bs-target="#modalEditBank{{ $b->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada akun bank resmi yang didaftarkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach($banks as $b)
        <div class="modal fade" id="modalEditBank{{ $b->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Ubah Informasi Rekening</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('admin.bank.update', $b->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body text-start">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Bank / Penyedia E-Wallet</label>
                                <input type="text" name="nama_bank" class="form-control" value="{{ $b->nama_bank }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Logo Bank / E-Wallet (Opsional)</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <small class="text-muted d-block mt-1">Format: PNG, JPG, JPEG (Maksimal 1MB). Kosongkan jika tidak ingin mengubah logo saat ini.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor Rekening</label>
                                <input type="text" name="nomor_rekening" class="form-control" value="{{ $b->nomor_rekening }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Pemilik (Atas Nama)</label>
                                <input type="text" name="atas_nama" class="form-control" value="{{ $b->atas_nama }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Keterangan Transfer (Opsional)</label>
                                <textarea name="keterangan" class="form-control" rows="2">{{ $b->keterangan }}</textarea>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold d-block">Status Rekening</label>
                                <div class="form-check form-switch">
                                    <input type="hidden" name="is_aktif" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_aktif"
                                        id="switchAktif{{ $b->id }}" value="1" {{ $b->is_aktif ? 'checked' : '' }}>
                                    <label class="form-check-label" for="switchAktif{{ $b->id }}">Aktifkan Rekening (Tampilkan ke User)</label>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark fw-semibold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="modalTambahBank" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Rekening Bank Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('admin.bank.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bank / Penyedia E-Wallet</label>
                            <input type="text" name="nama_bank" class="form-control" placeholder="Contoh: Bank BRI, Bank Syariah Indonesia (BSI)" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Logo Bank / E-Wallet</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-1">Format: PNG, JPG, JPEG (Maksimal 1MB)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Rekening / No. Virtual Account</label>
                            <input type="text" name="nomor_rekening" class="form-control" placeholder="Contoh: 1234-5678-9012-345" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pemilik Rekening (Atas Nama)</label>
                            <input type="text" name="atas_nama" class="form-control" placeholder="Contoh: Yayasan SD IT Nurul Ummah tigo Jangko" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan / Instruksi Tambahan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Transfer via ATM, Mobile Banking, atau Internet Banking"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Rekening</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
