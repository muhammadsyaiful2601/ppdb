@extends('layouts.app')
@section('title', 'Hasil Seleksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Hasil Seleksi</h5>
        <small class="text-muted">{{ $pendaftaran->nama_siswa }} — {{ $pendaftaran->jenjang }} #{{ $pendaftaran->nomor_pendaftaran }}</small>
    </div>
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    {{-- Form Penilaian --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Form Penilaian & Keputusan Seleksi</h6>
            </div>
            <div class="card-body">

                @if($hasilSeleksi)
                <div class="alert alert-info d-flex align-items-center">
                    <i class="bi bi-info-circle me-2"></i>
                    Hasil seleksi sudah pernah diisi. Simpan ulang untuk memperbarui.
                    Notifikasi <strong>tidak</strong> akan dikirim ulang otomatis saat update.
                </div>
                @endif

                <form action="{{ $hasilSeleksi
                    ? route('admin.hasil_seleksi.update', $hasilSeleksi)
                    : route('admin.hasil_seleksi.store', $pendaftaran) }}"
                      method="POST">
                    @csrf
                    @if($hasilSeleksi) @method('PUT') @endif

                    {{-- Nilai Tes --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nilai Tes
                            <small class="text-muted fw-normal">(0 – 100, opsional)</small>
                        </label>
                        <div class="row align-items-center">
                            <div class="col-4">
                                <input type="number" name="nilai_kuis" id="nilaiKuis"
                                       class="form-control @error('nilai_kuis') is-invalid @enderror"
                                       min="0" max="100" step="0.5"
                                       value="{{ old('nilai_kuis', $hasilSeleksi?->nilai_kuis) }}"
                                       oninput="hitungNilaiAkhir()">
                                @error('nilai_kuis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Nilai Wawancara --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nilai Wawancara
                            <small class="text-muted fw-normal">(0 – 100, opsional)</small>
                        </label>
                        <input type="number" name="nilai_wawancara" id="nilaiWawancara"
                               class="form-control @error('nilai_wawancara') is-invalid @enderror"
                               style="max-width:160px"
                               min="0" max="100" step="0.5"
                               value="{{ old('nilai_wawancara', $hasilSeleksi?->nilai_wawancara) }}"
                               oninput="hitungNilaiAkhir()">
                        @error('nilai_wawancara') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nilai Akhir (otomatis) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai Akhir <small class="text-muted fw-normal">(rata-rata otomatis)</small></label>
                        <div class="input-group" style="max-width:160px">
                            <input type="text" id="nilaiAkhirDisplay" class="form-control bg-light fw-bold text-primary"
                                   value="{{ $hasilSeleksi?->nilai_akhir ?? '-' }}" readonly>
                            <span class="input-group-text">/ 100</span>
                        </div>
                    </div>

                    <hr>

                    {{-- Keputusan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keputusan Seleksi <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="keputusan" id="keputusanLulus"
                                       value="lulus" {{ old('keputusan', $hasilSeleksi?->keputusan) === 'lulus' ? 'checked' : '' }} required>
                                <label class="btn btn-outline-success w-100" for="keputusanLulus">
                                    <i class="bi bi-check-circle me-1"></i> LULUS
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="keputusan" id="keputusanTidak"
                                       value="tidak_lulus" {{ old('keputusan', $hasilSeleksi?->keputusan) === 'tidak_lulus' ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger w-100" for="keputusanTidak">
                                    <i class="bi bi-x-circle me-1"></i> TIDAK LULUS
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan <small class="text-muted fw-normal">(terlihat oleh user)</small></label>
                        <textarea name="catatan" class="form-control" rows="3"
                                  placeholder="Contoh: Masya Allah, ananda menunjukkan potensi yang baik...">{{ old('catatan', $hasilSeleksi?->catatan) }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-1"></i>
                            {{ $hasilSeleksi ? 'Perbarui Hasil Seleksi' : 'Simpan & Kirim Notifikasi ke User' }}
                        </button>
                    </div>

                    @if(!$hasilSeleksi)
                    <p class="text-muted text-center small mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Notifikasi hasil seleksi akan otomatis terkirim ke user saat pertama kali disimpan.
                    </p>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Panel Kanan: Info Siswa & Riwayat --}}
    <div class="col-md-5">

        {{-- Info Siswa --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-person me-1"></i> Data Calon Siswa</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Nama</td><td><strong>{{ $pendaftaran->nama_siswa }}</strong></td></tr>
                    <tr><td class="text-muted">Jenjang</td><td><span class="badge bg-primary">{{ $pendaftaran->jenjang }}</span></td></tr>
                    <tr><td class="text-muted">Jenis Kelamin</td><td>{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><td class="text-muted">Tanggal Lahir</td><td>{{ $pendaftaran->tanggal_lahir->format('d M Y') }}</td></tr>
                    <tr><td class="text-muted">Umur</td><td><strong>{{ $pendaftaran->umurSiswa() }} tahun</strong></td></tr>
                    <tr><td class="text-muted">Asal Sekolah</td><td>{{ $pendaftaran->asal_sekolah ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Nama Ayah</td><td>{{ $pendaftaran->nama_ayah }}</td></tr>
                    <tr><td class="text-muted">Nama Ibu</td><td>{{ $pendaftaran->nama_ibu }}</td></tr>
                </table>
            </div>
        </div>

        {{-- Status Verifikasi --}}
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Status Berkas</h6></div>
            <div class="card-body">
                {{-- Pembayaran --}}
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span><i class="bi bi-credit-card me-1"></i> Pembayaran</span>
                    @if($pendaftaran->pembayaran)
                        @if($pendaftaran->pembayaran->status_verifikasi === 'diterima')
                            <span class="badge bg-success">✓ Diterima</span>
                        @elseif($pendaftaran->pembayaran->status_verifikasi === 'ditolak')
                            <span class="badge bg-danger">✗ Ditolak</span>
                        @else
                            <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                        @endif
                    @else
                        <span class="badge bg-secondary">Belum Upload</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Riwayat Penilaian (jika sudah ada) --}}
        @if($hasilSeleksi)
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Riwayat Penilaian</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Dinilai oleh</td>
                        <td>{{ $hasilSeleksi->penilai?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Waktu Penilaian</td>
                        <td>{{ $hasilSeleksi->dinilai_at?->format('d M Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keputusan Lama</td>
                        <td>
                            <span class="badge {{ $hasilSeleksi->keputusan === 'lulus' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst(str_replace('_', ' ', $hasilSeleksi->keputusan)) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Hitung nilai akhir otomatis saat input berubah
function hitungNilaiAkhir() {
    const kuisEl = document.getElementById('nilaiKuis');
    const kuis = kuisEl ? parseFloat(kuisEl.value) : NaN;
    const wawancara = parseFloat(document.getElementById('nilaiWawancara').value);
    const display = document.getElementById('nilaiAkhirDisplay');

    const values = [kuis, wawancara].filter(v => !isNaN(v));
    if (values.length === 0) {
        display.value = '-';
        return;
    }
    const avg = values.reduce((a, b) => a + b, 0) / values.length;
    display.value = avg.toFixed(2);
}
</script>
@endpush
@endsection
