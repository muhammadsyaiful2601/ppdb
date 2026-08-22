@extends('layouts.app')
@section('title', 'Status Pendaftaran')

@push('styles')
<style>
/* Timeline */
.tl-wrap { position: relative; }
.tl-item { display: flex; margin-bottom: 0; position: relative; }
.tl-item:not(:last-child) .tl-line {
    position: absolute;
    left: 12px; top: 26px;
    width: 2px;
    height: calc(100% + 0px);
    background: #e0e8f0;
}
.tl-item.tl-done:not(:last-child) .tl-line { background: #1a6b3a; }
.tl-item.tl-active:not(:last-child) .tl-line { background: #e0e8f0; }

.tl-circle {
    width: 26px; height: 26px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 700; flex-shrink: 0;
    position: relative; z-index: 1; margin-top: 2px;
}
.tl-circle.done    { background: #1a6b3a; color: #fff; }
.tl-circle.active  { background: #fff; color: #1a6b3a; border: 2px solid #1a6b3a; }
.tl-circle.waiting { background: #fff8e1; color: #e67e22; border: 2px solid #f39c12; }
.tl-circle.locked  { background: #f0f4f8; color: #adb5bd; border: 2px solid #e0e8f0; }

.tl-body { margin-left: 12px; padding-bottom: 18px; flex: 1; }
.tl-label {
    font-size: .85rem; font-weight: 600;
    line-height: 1.3; margin-bottom: 3px;
}
.tl-label.done    { color: #1a6b3a; }
.tl-label.active  { color: #1a6b3a; }
.tl-label.waiting { color: #e67e22; }
.tl-label.locked  { color: #adb5bd; }
.tl-info { font-size: .75rem; color: #6c757d; margin-bottom: 2px; }
.tl-link { font-size: .75rem; color: #1a6b3a; text-decoration: none; font-weight: 500; }
.tl-link:hover { text-decoration: underline; }

/* WA Button */
.btn-wa {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 14px; border-radius: 8px;
    font-size: .78rem; font-weight: 600;
    text-decoration: none; border: none;
    margin-top: 4px;
}
.btn-wa-umum   { background: #25D366; color: #fff; }
.btn-wa-jenjang { background: #128C7E; color: #fff; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Status Pendaftaran</h5>
        <small class="text-muted">
            {{ $pendaftaran->nama_siswa }} —
            {{ $pendaftaran->jenjang }}
            #{{ $pendaftaran->nomor_pendaftaran }}
        </small>
    </div>
    <a href="{{ route('user.pendaftaran.index') }}"
       class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Banner Status Utama --}}
<div class="card mb-3"
     style="border-left:5px solid
     @if($pendaftaran->status==='lulus') #1a6b3a
     @elseif($pendaftaran->status==='tidak_lulus') #dc3545
     @elseif($pendaftaran->status==='review') #fd7e14
     @else #0d6efd @endif">
    <div class="card-body d-flex align-items-center gap-3">
        <div style="font-size:2.5rem">
            @if($pendaftaran->status==='lulus') 🎉
            @elseif($pendaftaran->status==='tidak_lulus') 📋
            @elseif($pendaftaran->status==='review') 🔍
            @elseif($pendaftaran->status==='submitted') ✅
            @else 📝 @endif
        </div>
        <div>
            <h5 class="mb-0">{{ $pendaftaran->labelStatus() }}</h5>
            <p class="text-muted mb-0 small">
                @if($pendaftaran->status==='draft')
                    Formulir belum dikirim. Segera lengkapi data dan kirim pendaftaran.
                @elseif($pendaftaran->status==='submitted')
                    Formulir dikirim. Selesaikan pembayaran untuk melanjutkan proses seleksi.
                @elseif($pendaftaran->status==='review')
                    Data sedang diverifikasi panitia PPDB. Mohon tunggu pengumuman.
                @elseif($pendaftaran->status==='lulus')
                    Selamat! Ananda dinyatakan LULUS. Segera konfirmasi daftar ulang dan gabung Grup WA jenjang.
                @else
                    Mohon maaf, ananda belum berhasil dalam seleksi kali ini. Tetap semangat!
                @endif
            </p>
        </div>
        @if($pendaftaran->status==='lulus')
        <div class="ms-auto">
            <a href="{{ route('user.daftar_ulang.show', $pendaftaran) }}"
               class="btn btn-success btn-sm">
                <i class="bi bi-star me-1"></i> Daftar Ulang
            </a>
        </div>
        @endif
    </div>
</div>

<div class="row">

    {{-- ── Kolom Kiri: Timeline Alur ── --}}
    <div class="col-md-5 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-list-check me-1"></i> Alur Pendaftaran
                </h6>
            </div>
            <div class="card-body">
                @php
                    // ── Status tiap langkah ──
                    $s1_done  = $pendaftaran->status !== 'draft';
                    $s2_done  = $pendaftaran->pembayaran?->status_verifikasi === 'diterima';
                    $s2_wait  = $pendaftaran->pembayaran && $pendaftaran->pembayaran->status_verifikasi === 'menunggu';
                    $s2_tolak = $pendaftaran->pembayaran?->status_verifikasi === 'ditolak';
                    $s5_done  = in_array($pendaftaran->status, ['lulus','tidak_lulus']);
                    $s5_lulus = $pendaftaran->status === 'lulus';
                    $s6_done  = $pendaftaran->daftarUlang?->sudah_daftar_ulang;

                    // Link WA
                    $linkWaUmum    = \App\Models\PengaturanUmum::getValue('link_wa_umum');
                    $linkWaJenjang = \App\Models\PengaturanSpmb::where('jenjang', $pendaftaran->jenjang)
                                        ->value('link_grup_wa');

                    // ── Susun timeline sesuai jenjang ──

                    $timeline = [];

                    // Langkah 1: Register & Login
                    $timeline[] = [
                        'no'     => 1,
                        'label'  => 'Register & Login',
                        'status' => 'done',
                        'info'   => 'Akun terdaftar sejak ' . $pendaftaran->created_at->format('d M Y'),
                        'link'   => null,
                        'extra'  => null,
                    ];

                    // Langkah 2: Isi Formulir
                    $timeline[] = [
                        'no'     => 2,
                        'label'  => 'Isi Formulir Pendaftaran',
                        'status' => 'done',
                        'info'   => 'Formulir sudah diisi pada ' . $pendaftaran->created_at->format('d M Y'),
                        'link'   => route('user.pendaftaran.edit', $pendaftaran),
                        'extra'  => null,
                    ];

                    // Langkah 3: Kirim Pendaftaran
                    $timeline[] = [
                        'no'     => 3,
                        'label'  => 'Kirim Pendaftaran',
                        'status' => $s1_done ? 'done' : 'active',
                        'info'   => $s1_done ? 'Sudah dikirim ✓' : 'Belum dikirim',
                        'link'   => !$s1_done ? route('user.pendaftaran.edit', $pendaftaran) : null,
                        'extra'  => null,
                    ];

                    // Langkah 4: Upload Bukti & Grup WA Umum
                    $timeline[] = [
                        'no'     => 4,
                        'label'  => 'Upload Bukti & Grup WA Umum',
                        'status' => $s2_done ? 'done' : ($s2_wait ? 'waiting' : ($s1_done ? 'active' : 'locked')),
                        'info'   => !$pendaftaran->pembayaran
                            ? 'Belum upload bukti pembayaran'
                            : match($pendaftaran->pembayaran->status_verifikasi) {
                                'diterima' => 'Diterima ✓ — Grup WA Umum tersedia',
                                'ditolak'  => 'Ditolak — silakan upload ulang',
                                default    => 'Menunggu verifikasi admin',
                            },
                        'link'   => $s1_done ? route('user.pembayaran.show', $pendaftaran) : null,
                        'extra'  => $s2_done ? 'wa_umum' : null,
                    ];

                    // Langkah 5: Pengumuman Hasil
                    $timeline[] = [
                        'no'     => 5,
                        'label'  => 'Pengumuman Hasil Seleksi',
                        'status' => $s5_done ? 'done' : ($s2_done ? 'waiting' : 'locked'),
                        'info'   => $s5_lulus
                            ? 'LULUS 🎉'
                            : ($s5_done ? 'Tidak Lulus' : 'Belum diumumkan'),
                        'link'   => null,
                        'extra'  => null,
                    ];

                    // Langkah 6: Daftar Ulang & WA Jenjang
                    $timeline[] = [
                        'no'     => 6,
                        'label'  => 'Daftar Ulang & WA Jenjang',
                        'status' => $s6_done ? 'done' : ($s5_lulus ? 'active' : 'locked'),
                        'info'   => !$s5_lulus
                            ? 'Hanya untuk peserta yang lulus'
                            : ($s6_done ? 'Sudah konfirmasi ✓' : 'Belum dikonfirmasi'),
                        'link'   => $s5_lulus ? route('user.daftar_ulang.show', $pendaftaran) : null,
                        'extra'  => $s5_lulus ? 'wa_jenjang' : null,
                    ];
                @endphp

                <div class="tl-wrap">
                    @foreach($timeline as $i => $step)
                    @php
                        $isLast = $i === count($timeline) - 1;
                        $sc = $step['status']; // done/active/waiting/locked
                    @endphp
                    <div class="tl-item tl-{{ $sc }}">
                        {{-- Garis vertikal --}}
                        @if(!$isLast)
                        <div class="tl-line"></div>
                        @endif

                        {{-- Lingkaran --}}
                        <div class="tl-circle {{ $sc }}">
                            @if($sc === 'done')
                                <i class="bi bi-check"></i>
                            @elseif($sc === 'waiting')
                                <i class="bi bi-hourglass-split" style="font-size:.6rem"></i>
                            @else
                                {{ $step['no'] }}
                            @endif
                        </div>

                        {{-- Konten --}}
                        <div class="tl-body">
                            <div class="tl-label {{ $sc }}">{{ $step['label'] }}</div>
                            <div class="tl-info">{{ $step['info'] }}</div>

                            {{-- Link aksi --}}
                            @if($step['link'])
                            <a href="{{ $step['link'] }}" class="tl-link">
                                Klik di sini →
                            </a>
                            @endif

                            {{-- Extra: tombol WA --}}
                            @if($step['extra'] === 'wa_umum' && $linkWaUmum)
                            <div class="mt-1">
                                <a href="{{ $linkWaUmum }}" target="_blank" class="btn-wa btn-wa-umum">
                                    <i class="bi bi-whatsapp"></i>
                                    Gabung Grup WA Umum
                                </a>
                            </div>
                            @elseif($step['extra'] === 'wa_umum' && !$linkWaUmum)
                            <div class="tl-info mt-1">
                                <i class="bi bi-whatsapp"></i>
                                Link WA Umum belum tersedia — hubungi panitia.
                            </div>
                            @endif

                            @if($step['extra'] === 'wa_jenjang' && $linkWaJenjang)
                            <div class="mt-1">
                                <a href="{{ $linkWaJenjang }}" target="_blank" class="btn-wa btn-wa-jenjang">
                                    <i class="bi bi-whatsapp"></i>
                                    Gabung Grup WA {{ $pendaftaran->jenjang }}
                                </a>
                            </div>
                            @elseif($step['extra'] === 'wa_jenjang' && !$linkWaJenjang)
                            <div class="tl-info mt-1">
                                <i class="bi bi-whatsapp"></i>
                                Link WA {{ $pendaftaran->jenjang }} belum tersedia — hubungi panitia.
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    {{-- ── Kolom Kanan: Data, Dokumen, Hasil ── --}}
    <div class="col-md-7">

        {{-- Ringkasan Data --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-person me-1"></i> Ringkasan Data</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <p class="mb-1">
                            <small class="text-muted">Nama Siswa</small><br>
                            <strong>{{ $pendaftaran->nama_siswa }}</strong>
                        </p>
                        <p class="mb-1">
                            <small class="text-muted">Jenjang</small><br>
                            <strong>{{ $pendaftaran->jenjang }}</strong>
                        </p>
                        <p class="mb-0">
                            <small class="text-muted">Tanggal Lahir</small><br>
                            <strong>{{ $pendaftaran->tanggal_lahir->format('d M Y') }}</strong>
                        </p>
                    </div>
                    <div class="col-6">
                        <p class="mb-1">
                            <small class="text-muted">Nama Ayah</small><br>
                            <strong>{{ $pendaftaran->nama_ayah }}</strong>
                        </p>
                        <p class="mb-1">
                            <small class="text-muted">Nama Ibu</small><br>
                            <strong>{{ $pendaftaran->nama_ibu }}</strong>
                        </p>
                        <p class="mb-0">
                            <small class="text-muted">No. HP Ortu</small><br>
                            <strong>{{ $pendaftaran->no_hp_ortu }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Dokumen --}}
        @php
            $pendaftaran->load('dokumens');
            $kelengkapan = \App\Models\DokumenPendaftaran::cekKelengkapan($pendaftaran);
        @endphp
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-folder me-1"></i> Status Dokumen</h6>
                <a href="{{ route('user.dokumen.show', $pendaftaran) }}"
                   class="btn btn-sm btn-outline-primary">
                    Kelola Dokumen
                </a>
            </div>
            <div class="card-body p-0">
                @foreach($kelengkapan['detail'] as $key => $item)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <span style="font-size:.85rem">
                        {{ $item['info']['label'] }}
                        @if($item['info']['opsional'])
                            <span class="badge bg-secondary" style="font-size:.6rem">Opsional</span>
                        @endif
                    </span>
                    @php $st = $item['status']; @endphp
                    <span class="badge {{ $st==='diterima'?'bg-success':($st==='ditolak'?'bg-danger':($st==='menunggu'?'bg-warning text-dark':'bg-secondary')) }}">
                        @if($st==='diterima') ✓ Diterima
                        @elseif($st==='ditolak') ✗ Ditolak
                        @elseif($st==='menunggu') ⏳ Menunggu
                        @else Belum Upload @endif
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Hasil Seleksi --}}
        @if($pendaftaran->hasilSeleksi && in_array($pendaftaran->status, ['lulus','tidak_lulus']))
        <div class="card mb-3"
             style="border-left:4px solid {{ $pendaftaran->status==='lulus'?'#1a6b3a':'#dc3545' }}">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-trophy me-1"></i> Hasil Seleksi</h6>
            </div>
            <div class="card-body">
                <div class="row text-center mb-2">
                    @if($pendaftaran->hasilSeleksi->nilai_kuis !== null)
                    <div class="col-4">
                        <div style="font-size:1.6rem;font-weight:700;color:#1a6b3a">
                            {{ $pendaftaran->hasilSeleksi->nilai_kuis }}
                        </div>
                        <small class="text-muted">Nilai Ujian</small>
                    </div>
                    @endif
                    @if($pendaftaran->hasilSeleksi->nilai_wawancara !== null)
                    <div class="col-4">
                        <div style="font-size:1.6rem;font-weight:700;color:#1a6b3a">
                            {{ $pendaftaran->hasilSeleksi->nilai_wawancara }}
                        </div>
                        <small class="text-muted">Nilai Wawancara</small>
                    </div>
                    @endif
                    @if($pendaftaran->hasilSeleksi->nilai_akhir !== null)
                    <div class="col-4">
                        <div style="font-size:1.6rem;font-weight:700;
                            color:{{ $pendaftaran->status==='lulus'?'#1a6b3a':'#dc3545' }}">
                            {{ $pendaftaran->hasilSeleksi->nilai_akhir }}
                        </div>
                        <small class="text-muted">Nilai Akhir</small>
                    </div>
                    @endif
                </div>
                @if($pendaftaran->hasilSeleksi->catatan)
                <div class="alert {{ $pendaftaran->status==='lulus'?'alert-success':'alert-secondary' }} py-2 mb-0">
                    <small>
                        <i class="bi bi-chat-left-text me-1"></i>
                        <strong>Catatan Panitia:</strong>
                        {{ $pendaftaran->hasilSeleksi->catatan }}
                    </small>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Notifikasi --}}
        @if($pendaftaran->notifikasis->count() > 0)
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bell me-1"></i> Notifikasi Terkait</h6>
            </div>
            <div class="card-body p-0">
                @foreach($pendaftaran->notifikasis->take(5) as $notif)
                <div class="p-3 border-bottom {{ !$notif->sudah_dibaca ? 'bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem">
                                @if(!$notif->sudah_dibaca)
                                <span class="badge bg-warning text-dark me-1"
                                      style="font-size:.6rem">BARU</span>
                                @endif
                                {{ $notif->judul }}
                            </div>
                            <div class="text-muted" style="font-size:.82rem">{{ $notif->pesan }}</div>
                        </div>
                        <small class="text-muted ms-2 flex-shrink-0">
                            {{ $notif->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
                @endforeach
            </div>
            @if($pendaftaran->notifikasis->count() > 5)
            <div class="card-footer text-center">
                <a href="{{ route('user.notifikasi.index') }}"
                   class="btn btn-sm btn-outline-primary">
                    Lihat Semua Notifikasi
                </a>
            </div>
            @endif
        </div>
        @endif

    </div>
</div>

@endsection
