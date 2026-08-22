@extends('layouts.app')
@section('title', 'Pengaturan PPDB')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan PPDB</h4>
            <small class="text-muted">Kelola konfigurasi pendaftaran per jenjang</small>
        </div>
    </div>

    {{-- 1. Link WA Umum (Global) — kartu redesign --}}
    <div class="card mb-4 overflow-hidden" style="border:1px solid #9FE1CB">
        {{-- Header hijau --}}
        <div class="card-header d-flex align-items-center gap-3 py-3"
            style="background:#E1F5EE; border-bottom:1px solid #9FE1CB">
            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                style="width:40px;height:40px;background:#1D9E75">
                <i class="bi bi-whatsapp text-white fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold" style="color:#085041;font-size:.95rem">
                    Link Grup WA Umum
                </div>
                <div style="font-size:.78rem;color:#0F6E56">
                    Langkah 4 — muncul setelah pembayaran diverifikasi
                </div>
            </div>
            <span class="badge rounded-pill" style="background:#9FE1CB;color:#085041;font-size:.72rem">
                Semua jenjang
            </span>
        </div>

        {{-- Body: URL + tombol edit --}}
        <div class="card-body d-flex align-items-center gap-3 py-3">
            <div class="flex-grow-1">
                <div class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.05em">
                    URL Grup WhatsApp
                </div>
                @if (!empty($pengaturanUmum['link_wa_umum']))
                    <a href="{{ $pengaturanUmum['link_wa_umum'] }}" target="_blank" class="text-break text-success"
                        style="font-size:.85rem;word-break:break-all">
                        {{ $pengaturanUmum['link_wa_umum'] }}
                    </a>
                @else
                    <span class="fst-italic text-secondary" style="font-size:.85rem">
                        Belum diset — klik Edit untuk mengisi
                    </span>
                @endif
            </div>
            <a href="{{ url('admin/pengaturan/umum/edit') }}" class="btn btn-sm flex-shrink-0"
                style="border:1px solid #1D9E75;color:#0F6E56;white-space:nowrap">
                <i class="bi bi-pencil me-1"></i> Edit link
            </a>
        </div>

        {{-- Footer info --}}
        <div class="card-footer py-2 d-flex align-items-center gap-2"
            style="background:#f8fffe;border-top:1px solid #e0f4ee;font-size:.78rem;color:#555">
            <i class="bi bi-info-circle text-info"></i>
            Link ini otomatis tampil di dashboard pendaftar TK, SD, dan SMP setelah admin memverifikasi bukti bayar.
        </div>
    </div>

    <div class="row">
        @forelse($pengaturans as $p)
            {{-- Variabel di sini adalah $p --}}
            <div class="col-md-4 mb-3">
                <div class="card h-100" style="border-top: 4px solid {{ $p->is_aktif ? '#148f77' : '#adb5bd' }}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary me-1">{{ $p->jenjang }}</span>
                            <span class="fw-semibold">{{ $p->tahun_ajaran }}</span>
                        </div>
                        <span class="badge {{ $p->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                            {{ $p->is_aktif ? '🟢 Aktif' : '⚫ Nonaktif' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-3">
                            <tr>
                                <td class="text-muted">Buka</td>
                                <td>{{ $p->tanggal_buka?->format('d M Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tutup</td>
                                <td>{{ $p->tanggal_tutup?->format('d M Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Biaya</td>
                                <td>Rp {{ number_format($p->biaya_pendaftaran, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Link WA Grup (Lulus)</td>
                                <td>
                                    @if ($p->link_grup_wa)
                                        <a href="{{ $p->link_grup_wa }}" target="_blank"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-whatsapp"></i> Link {{ $p->jenjang }}
                                        </a>
                                    @else
                                        <span class="text-secondary small">Belum diset</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        {{-- 2. Link Grup WA Jenjang (Khusus Lulus) — tampilan saja, edit via tombol Edit --}}
                        <div class="mb-3 p-2 bg-light rounded">
                            <div class="fw-semibold small mb-1">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                Link Grup WA Jenjang (Khusus Lulus)
                            </div>
                            @if ($p->link_grup_wa)
                                <a href="{{ $p->link_grup_wa }}" target="_blank" class="text-break small text-success"
                                    style="word-break:break-all">{{ $p->link_grup_wa }}</a>
                            @else
                                <span class="text-secondary small fst-italic">Belum diset — klik Edit untuk mengisi</span>
                            @endif
                            <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                Muncul di Langkah 8 — hanya untuk peserta lulus {{ $p->jenjang }}
                            </div>
                        </div>

                        @if ($p->keterangan)
                            <p class="text-muted small mt-2 mb-0">{{ $p->keterangan }}</p>
                        @endif
                    </div>

                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('admin.pengaturan.edit', $p) }}" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-pencil me-1"></i> Edit Pengaturan {{ $p->jenjang }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning shadow-sm">Belum ada pengaturan PPDB. Jalankan seeder atau tambah data
                    manual.</div>
            </div>
        @endforelse
    </div>
@endsection
