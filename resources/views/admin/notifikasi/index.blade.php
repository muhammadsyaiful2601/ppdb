@extends('layouts.app')
@section('title', 'Riwayat Notifikasi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-bell me-2"></i>Riwayat Notifikasi Terkirim</h4>
            <small class="text-muted">Semua notifikasi yang dikirim ke user</small>
        </div>
        <span class="badge bg-secondary">Total: {{ $notifikasis->total() }}</span>
    </div>

    @if ($notifikasis->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell-slash" style="font-size:3rem;color:#ccc"></i>
                <h5 class="mt-3 text-muted">Belum Ada Notifikasi</h5>
                <p class="text-muted">Notifikasi yang Anda kirim ke user akan tampil di sini.</p>
            </div>
        </div>
    @else
        {{-- Filter / Search --}}
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <input type="text" name="search" {{-- ← harus "search" --}} class="form-control form-control-sm"
                            value="{{ request('search') }}" {{-- ← isi nilai lama --}}
                            placeholder="Cari nama user atau judul...">
                    </div>
                    <div class="col-md-2">
                        <select name="tipe" class="form-select form-select-sm"> {{-- ← harus "tipe" --}}
                            <option value="">Semua Tipe</option>
                            @foreach (['info', 'pembayaran', 'hasil_seleksi', 'daftar_ulang', 'umum'] as $t)
                                <option value="{{ $t }}" {{ request('tipe') === $t ? 'selected' : '' }}>
                                    {{-- ← selected dari request --}}
                                    {{ ucfirst(str_replace('_', ' ', $t)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-1">
                        <a href="{{ route('admin.notifikasi.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Notifikasi --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Penerima</th>
                                <th>Tipe</th>
                                <th>Judul & Pesan</th>
                                <th>Status Baca</th>
                                <th>Waktu Kirim</th>
                                <th>Pendaftaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notifikasis as $i => $notif)
                                <tr>
                                    <td class="text-muted">{{ $notifikasis->firstItem() + $i }}</td>

                                    {{-- Penerima --}}
                                    <td>
                                        <div class="fw-semibold">{{ $notif->user->name }}</div>
                                        <small class="text-muted">{{ $notif->user->email }}</small>
                                    </td>

                                    {{-- Tipe Badge --}}
                                    <td>
                                        <span
                                            class="badge
                                    @switch($notif->tipe)
                                        @case('pembayaran') bg-warning text-dark @break
                                        @case('hasil_seleksi') bg-success @break
                                        @case('daftar_ulang') bg-primary @break
                                        @default bg-secondary
                                    @endswitch">
                                            @switch($notif->tipe)
                                                @case('pembayaran')
                                                    💳
                                                @break

                                                @case('hasil_seleksi')
                                                    🏆
                                                @break

                                                @case('daftar_ulang')
                                                    📝
                                                @break

                                                @default
                                                    ℹ️
                                            @endswitch
                                            {{ ucfirst(str_replace('_', ' ', $notif->tipe)) }}
                                        </span>
                                    </td>

                                    {{-- Judul & Pesan --}}
                                    <td>
                                        <div class="fw-semibold" style="font-size:.9rem">{{ $notif->judul }}</div>
                                        <small class="text-muted"
                                            style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                                            {{ $notif->pesan }}
                                        </small>
                                    </td>

                                    {{-- Status Baca --}}
                                    <td class="text-center">
                                        @if ($notif->sudah_dibaca)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check2-all me-1"></i>Dibaca
                                            </span>
                                            <br><small
                                                class="text-muted">{{ $notif->dibaca_at?->format('d M H:i') }}</small>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-clock me-1"></i>Belum Dibaca
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Waktu Kirim --}}
                                    <td>
                                        <div style="font-size:.85rem">{{ $notif->created_at->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $notif->created_at->format('H:i') }}</small>
                                    </td>

                                    {{-- Link ke Pendaftaran --}}
                                    <td>
                                        @if ($notif->pendaftaran)
                                            <a href="{{ route('admin.pendaftaran.show', $notif->pendaftaran) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="{{ $notif->pendaftaran->nomor_pendaftaran }}">
                                                <i class="bi bi-eye"></i>
                                                <span style="font-size:.75rem">{{ $notif->pendaftaran->nama_siswa }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($notifikasis->hasPages())
                <div class="card-footer">
                    {{ $notifikasis->withQueryString()->links() }}
                </div>
            @endif
        </div>

        {{-- Ringkasan statistik notifikasi --}}
        <div class="row mt-3">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#1a6b3a">{{ $notifikasis->total() }}</div>
                        <small class="text-muted">Total Terkirim</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#148f77">
                            {{ $notifikasis->getCollection()->where('sudah_dibaca', true)->count() }}
                        </div>
                        <small class="text-muted">Sudah Dibaca (halaman ini)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body py-2">
                        <div class="fw-bold" style="font-size:1.4rem;color:#d68910">
                            {{ $notifikasis->getCollection()->where('sudah_dibaca', false)->count() }}
                        </div>
                        <small class="text-muted">Belum Dibaca (halaman ini)</small>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
