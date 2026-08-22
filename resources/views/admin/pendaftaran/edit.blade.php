@extends('layouts.app')
@section('title', 'Edit Data Pendaftar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Data Pendaftar</h5>
        <small class="text-muted">#{{ $pendaftaran->nomor_pendaftaran }} — {{ $pendaftaran->nama_siswa }}</small>
    </div>
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
    </a>
</div>

<div class="row">
    {{-- Form Edit --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Data Calon Siswa</h6></div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftaran.update', $pendaftaran) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Informasi dasar yang bisa admin ubah --}}
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_siswa"
                                   class="form-control @error('nama_siswa') is-invalid @enderror"
                                   value="{{ old('nama_siswa', $pendaftaran->nama_siswa) }}" required>
                            @error('nama_siswa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                            <select name="jenjang" class="form-select @error('jenjang') is-invalid @enderror" required>
                                @foreach(['SDIT'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang', $pendaftaran->jenjang) === $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                                @endforeach
                            </select>
                            @error('jenjang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="nama_ayah" class="form-control"
                                   value="{{ old('nama_ayah', $pendaftaran->nama_ayah) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" class="form-control"
                                   value="{{ old('nama_ibu', $pendaftaran->nama_ibu) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP Orang Tua</label>
                            <input type="text" name="no_hp_ortu" class="form-control"
                                   value="{{ old('no_hp_ortu', $pendaftaran->no_hp_ortu) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control"
                                   value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold text-primary mb-3">Status & Catatan Admin</h6>

                    <div class="mb-3">
                        <label class="form-label">Status Pendaftaran <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach([
                                'draft'        => '📝 Draft',
                                'submitted'    => '✅ Submitted',
                                'review'       => '🔍 Sedang Direview',
                                'lulus'        => '🎉 Lulus',
                                'tidak_lulus'  => '❌ Tidak Lulus',
                            ] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $pendaftaran->status) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text text-warning">
                            ⚠️ Mengubah status langsung di sini tidak akan mengirim notifikasi otomatis ke user.
                            Gunakan fitur Hasil Seleksi untuk pengumuman lulus/tidak lulus agar notifikasi terkirim.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Admin <span class="text-muted small">(terlihat oleh user)</span></label>
                        <textarea name="catatan_admin" class="form-control" rows="3"
                                  placeholder="Tulis catatan internal untuk user...">{{ old('catatan_admin', $pendaftaran->catatan_admin) }}</textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Panel Info Kanan --}}
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Info Pendaftaran</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">No. Pendaftaran</td>
                        <td class="font-monospace fw-semibold">{{ $pendaftaran->nomor_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Didaftarkan oleh</td>
                        <td>{{ $pendaftaran->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td>{{ $pendaftaran->user->email }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Daftar</td>
                        <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Terakhir Update</td>
                        <td>{{ $pendaftaran->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0">Aksi Cepat</h6></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye me-1"></i> Lihat Detail Lengkap
                </a>
                <a href="{{ route('admin.hasil_seleksi.show', $pendaftaran) }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-trophy me-1"></i> Input Hasil Seleksi
                </a>
                <a href="{{ route('admin.notifikasi.create', $pendaftaran) }}" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-bell me-1"></i> Kirim Notifikasi
                </a>
                <a href="https://wa.me/{{ $pendaftaran->no_hp_ortu }}" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-whatsapp me-1"></i> Hubungi via WA
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
