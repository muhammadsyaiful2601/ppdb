@extends('layouts.app')
@section('title', 'Detail Pendaftar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Detail Pendaftar: {{ $pendaftaran->nama_siswa }}</h5>

        {{-- Bungkus tombol dalam satu div agar berkumpul di kanan --}}
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>

            <a href="{{ route('admin.pendaftaran.cetak-pdf', $pendaftaran) }}" target="_blank"
                class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Kolom Kiri: Data Diri --}}
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-person me-1"></i> Data Calon Siswa</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%">No. Pendaftaran</th>
                            <td class="font-monospace">{{ $pendaftaran->nomor_pendaftaran }}</td>
                        </tr>
                        <tr>
                            <th>Jenjang</th>
                            <td><span class="badge bg-primary">{{ $pendaftaran->jenjang }}</span></td>
                        </tr>
                        <tr>
                            <th>Nama Siswa</th>
                            <td>{{ $pendaftaran->nama_siswa }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $pendaftaran->tanggal_lahir->format('d F Y') }} ({{ $pendaftaran->umurSiswa() }} tahun)
                            </td>
                        </tr>
                        <tr>
                            <th>Tempat Lahir</th>
                            <td>{{ $pendaftaran->tempat_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Asal Sekolah</th>
                            <td>{{ $pendaftaran->asal_sekolah ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $pendaftaran->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ayah</th>
                            <td>{{ $pendaftaran->nama_ayah }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ibu</th>
                            <td>{{ $pendaftaran->nama_ibu }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Ortu</th>
                            <td>
                                {{ $pendaftaran->no_hp_ortu }}
                                <a href="https://wa.me/{{ $pendaftaran->no_hp_ortu }}?text={{ urlencode('Assalamu\'alaikum, kami dari panitia PPDB SD IT NURUL UMMAH TIGO JANGKO menghubungi terkait pendaftaran ananda ' . $pendaftaran->nama_siswa . '.') }}"
                                    target="_blank" class="btn btn-sm btn-success ms-2">
                                    <i class="bi bi-whatsapp"></i> Kirim WA
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="status-{{ $pendaftaran->status }}">{{ $pendaftaran->labelStatus() }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pembayaran, Seleksi --}}
        <div class="col-md-6">

            {{-- Pembayaran --}}
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-credit-card me-1"></i> Bukti Pembayaran</h6>
                    @if ($pendaftaran->pembayaran)
                        <span
                            class="badge {{ $pendaftaran->pembayaran->status_verifikasi === 'diterima' ? 'bg-success' : ($pendaftaran->pembayaran->status_verifikasi === 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ ucfirst($pendaftaran->pembayaran->status_verifikasi) }}
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($pendaftaran->pembayaran)
                        <p class="mb-1"><strong>Jumlah:</strong> Rp
                            {{ number_format($pendaftaran->pembayaran->jumlah, 0, ',', '.') }}</p>
                        <p class="mb-1"><strong>Transfer ke:</strong>
                            {{ $pendaftaran->pembayaran->bank?->nama_bank ?? '-' }}
                            ({{ $pendaftaran->pembayaran->bank?->nomor_rekening ?? '-' }})</p>
                        <p class="mb-1"><strong>Bank Pengirim:</strong> {{ $pendaftaran->pembayaran->bank_pengirim }} –
                            {{ $pendaftaran->pembayaran->nama_pengirim }}</p>
                        <p class="mb-2"><strong>Tanggal:</strong>
                            {{ $pendaftaran->pembayaran->tanggal_bayar?->format('d F Y') }}</p>
                        <a href="{{ $pendaftaran->pembayaran->urlBukti() }}" target="_blank"
                            class="btn btn-sm btn-outline-primary mb-2">
                            <i class="bi bi-eye me-1"></i> Lihat Bukti
                        </a>

                        @if ($pendaftaran->pembayaran->status_verifikasi === 'menunggu')
                            <form action="{{ route('admin.verifikasi.pembayaran', $pendaftaran->pembayaran) }}"
                                method="POST" class="mt-2">
                                @csrf
                                <div class="input-group mb-2">
                                    <input type="text" name="keterangan" class="form-control form-control-sm"
                                        placeholder="Keterangan (opsional)">
                                </div>
                                <div class="btn-group btn-group-sm w-100">
                                    <button name="status_verifikasi" value="diterima" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Terima
                                    </button>
                                    <button name="status_verifikasi" value="ditolak" class="btn btn-danger">
                                        <i class="bi bi-x-circle me-1"></i> Tolak
                                    </button>
                                </div>
                            </form>
                        @endif
                    @else
                        <p class="text-muted text-center py-2">Belum ada bukti pembayaran</p>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-folder me-1"></i> Verifikasi Dokumen</h6>
                    @php
                        $pendaftaran->load('dokumens');
                        $kelengkapan = \App\Models\DokumenPendaftaran::cekKelengkapan($pendaftaran);
                    @endphp
                    <span class="badge {{ $kelengkapan['lengkap'] ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $kelengkapan['total_selesai'] }}/{{ $kelengkapan['total_wajib'] }} dokumen wajib
                    </span>
                </div>
                <div class="card-body p-0">
                    @forelse($kelengkapan['detail'] as $jenisKey => $item)
                        @php
                            $info = $item['info'];
                            $dokumen = $item['dokumen'];
                            $status = $item['status'];
                        @endphp
                        <div class="p-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div style="font-size:.88rem;font-weight:600">
                                        {{ $info['label'] }}
                                        @if ($info['opsional'])
                                            <span class="badge bg-secondary ms-1" style="font-size:.6rem">Opsional</span>
                                        @endif
                                    </div>
                                </div>
                                <span
                                    class="badge
                    {{ $status === 'diterima' ? 'bg-success' : ($status === 'ditolak' ? 'bg-danger' : ($status === 'menunggu' ? 'bg-warning text-dark' : 'bg-secondary')) }}">
                                    @if ($status === 'diterima')
                                        ✓ Diterima
                                    @elseif($status === 'ditolak')
                                        ✗ Ditolak
                                    @elseif($status === 'menunggu')
                                        ⏳ Menunggu
                                    @else
                                        Belum Upload
                                    @endif
                                </span>
                            </div>

                            @if ($dokumen)
                                {{-- Info file --}}
                                <div class="mb-2" style="font-size:.8rem;color:#666">
                                    <i class="bi bi-file-earmark me-1"></i>
                                    {{ $dokumen->nama_file_asli }}
                                    ({{ $dokumen->ukuranFormat() }})
                                    —
                                    {{ $dokumen->created_at->format('d M Y H:i') }}
                                </div>

                                <a href="{{ $dokumen->urlFile() }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary mb-2" style="font-size:.78rem">
                                    <i class="bi bi-eye me-1"></i> Lihat Dokumen
                                </a>

                                {{-- Form verifikasi (hanya tampil jika status menunggu) --}}
                                @if ($status === 'menunggu')
                                    <form action="{{ route('admin.verifikasi.dokumen', $dokumen) }}" method="POST"
                                        class="mt-2">
                                        @csrf
                                        <div class="input-group mb-1">
                                            <input type="text" name="keterangan" class="form-control form-control-sm"
                                                placeholder="Keterangan (opsional, diisi jika ditolak)">
                                        </div>
                                        <div class="btn-group btn-group-sm w-100">
                                            <button type="submit" name="status_verifikasi" value="diterima"
                                                class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i> Terima
                                            </button>
                                            <button type="submit" name="status_verifikasi" value="ditolak"
                                                class="btn btn-danger">
                                                <i class="bi bi-x-circle me-1"></i> Tolak
                                            </button>
                                        </div>
                                    </form>
                                @elseif($status === 'ditolak' && $dokumen->keterangan)
                                    <div style="font-size:.78rem;color:#c0392b;margin-top:4px">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Alasan: {{ $dokumen->keterangan }}
                                    </div>
                                @elseif($status === 'diterima')
                                    <div style="font-size:.78rem;color:#148f77">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Diverifikasi oleh {{ $dokumen->verifikator?->name }}
                                        pada {{ $dokumen->verified_at?->format('d M Y H:i') }}
                                    </div>
                                @endif
                            @else
                                <div style="font-size:.82rem;color:#aaa;font-style:italic">
                                    <i class="bi bi-cloud-upload me-1"></i> Belum ada file yang diupload
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-3 text-muted text-center">Tidak ada dokumen untuk jenjang ini.</div>
                    @endforelse
                </div>
            </div>

            {{-- Hasil Seleksi --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-trophy me-1"></i> Hasil Seleksi & Penilaian</h6>
                </div>
                <div class="card-body">
                    <form
                        action="{{ $pendaftaran->hasilSeleksi ? route('admin.hasil_seleksi.update', $pendaftaran->hasilSeleksi) : route('admin.hasil_seleksi.store', $pendaftaran) }}"
                        method="POST">
                        @csrf
                        @if ($pendaftaran->hasilSeleksi)
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-6 mb-2">
                                <label class="form-label small">Nilai Tes</label>
                                <input type="number" name="nilai_kuis" class="form-control form-control-sm"
                                    min="0" max="100" step="0.5"
                                    value="{{ $pendaftaran->hasilSeleksi?->nilai_kuis }}">
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label small">Nilai Wawancara</label>
                                <input type="number" name="nilai_wawancara" class="form-control form-control-sm"
                                    min="0" max="100" step="0.5"
                                    value="{{ $pendaftaran->hasilSeleksi?->nilai_wawancara }}">
                            </div>
                        </div>

                        @if ($pendaftaran->hasilSeleksi?->nilai_akhir)
                            <div class="alert alert-info py-2 mb-2">
                                <small>Nilai Akhir: <strong>{{ $pendaftaran->hasilSeleksi->nilai_akhir }}</strong></small>
                            </div>
                        @endif

                        <div class="mb-2">
                            <label class="form-label small">Keputusan Seleksi <span class="text-danger">*</span></label>
                            <select name="keputusan" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Keputusan --</option>
                                <option value="lulus"
                                    {{ $pendaftaran->hasilSeleksi?->keputusan === 'lulus' ? 'selected' : '' }}>✅ Lulus
                                </option>
                                <option value="tidak_lulus"
                                    {{ $pendaftaran->hasilSeleksi?->keputusan === 'tidak_lulus' ? 'selected' : '' }}>❌
                                    Tidak Lulus</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Catatan</label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="2">{{ $pendaftaran->hasilSeleksi?->catatan }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-save me-1"></i> Simpan Hasil Seleksi & Kirim Notifikasi
                        </button>
                    </form>
                </div>
            </div>

            {{-- Kirim Notifikasi Manual --}}
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-bell me-1"></i> Kirim Notifikasi ke User</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.notifikasi.create', $pendaftaran) }}" class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-send me-1"></i> Kirim Notifikasi Manual
                    </a>
                </div>
            </div>


        </div>
    </div>

@endsection
