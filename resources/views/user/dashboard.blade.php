@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">👋 Selamat Datang, {{ auth()->user()->name }}!</h4>
            <small class="text-muted">Dashboard PPDB SD IT NURUL UMMAH TIGO JANGKO</small>
        </div>
        <a href="{{ route('user.pendaftaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Daftar Sekarang
        </a>
    </div>

    {{-- Notifikasi Terbaru --}}
    @if ($notifikasiTerbaru->count() > 0 && $notifTidakTerbaca > 0)
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="bi bi-bell-fill me-2"></i>
            Anda memiliki <strong class="mx-1">{{ $notifTidakTerbaca }}</strong> notifikasi baru.
            <a href="{{ route('user.notifikasi.index') }}" class="ms-2 btn btn-sm btn-warning">Lihat</a>
        </div>
    @endif

    {{-- Kartu Pendaftaran --}}
    @if ($pendaftarans->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-plus" style="font-size:3rem;color:#ccc"></i>
                <h5 class="mt-3 text-muted">Belum Ada Pendaftaran</h5>
                <p class="text-muted">Klik tombol "Daftar Sekarang" untuk memulai proses pendaftaran.</p>
                <a href="{{ route('user.pendaftaran.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Mulai Pendaftaran
                </a>
            </div>
        </div>
    @else
        @foreach ($pendaftarans as $pdft)
        @php
            // ── Ambil link WA ──
            $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
            $linkWaJenjang = \App\Models\PengaturanSpmb::where('jenjang', $pdft->jenjang)
                ->value('link_grup_wa');

            // ── Status tiap langkah ──
            $s2_done  = $pdft->pembayaran?->status_verifikasi === 'diterima';
            $s5_lulus = $pdft->status === 'lulus';
        @endphp
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-light text-dark me-2">{{ $pdft->jenjang }}</span>
                        <strong>{{ $pdft->nama_siswa }}</strong>
                        <small class="ms-2 opacity-75">#{{ $pdft->nomor_pendaftaran }}</small>
                    </div>
                    <span class="badge" style="
                        padding: 6px 14px;
                        border-radius: 50px;
                        font-weight: 500;
                        font-size: 0.75rem;
                        @if($pdft->status === 'draft')
                            background: #fff5f5; color: #38a169; border: 1px solid #107f13;
                        @elseif($pdft->status === 'submitted' || $pdft->status === 'review')
                            background: #f0fff4; color: #38a169; border: 1px solid #9ae6b4;
                        @elseif($pdft->status === 'lulus')
                            background: #e6fffa; color: #2c7a7b; border: 1px solid #b2f5ea;
                        @else
                            background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0;
                        @endif
                    ">
                        {{ $pdft->labelStatus() }}
                    </span>
                </div>

                <div class="card-body">
                    {{-- Progress Steps --}}
                    <div class="row text-center mb-3">
                        @php
                            $steps = [
                                ['icon' => 'file-text',      'label' => 'Formulir',   'done' => $pdft->status !== 'draft'],
                                ['icon' => 'credit-card',    'label' => 'Pembayaran', 'done' => $pdft->pembayaran?->status_verifikasi === 'diterima'],
                            ];
                            $steps[] = ['icon' => 'trophy', 'label' => 'Hasil', 'done' => in_array($pdft->status, ['lulus','tidak_lulus'])];
                        @endphp

                        @foreach ($steps as $i => $step)
                            <div class="col">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                                    style="width:40px;height:40px;
                                           background:{{ $step['done'] ? '#1a6b3a' : '#e9ecef' }};
                                           color:{{ $step['done'] ? '#fff' : '#6c757d' }}">
                                    <i class="bi bi-{{ $step['icon'] }}"></i>
                                </div>
                                <div style="font-size:.75rem;color:{{ $step['done'] ? '#1a6b3a' : '#6c757d' }}">
                                    {{ $step['label'] }}
                                    @if($step['done'])<i class="bi bi-check-circle-fill"></i>@endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════
                         TOMBOL WHATSAPP
                         Muncul sesuai tahap yang sudah tercapai
                    ══════════════════════════════════════════ --}}

                    {{-- Tombol WA UMUM: muncul setelah pembayaran diterima --}}
                    @if($s2_done && $linkWaUmum)
                    <div class="mb-2">
                        <a href="{{ $linkWaUmum }}" target="_blank"
                           class="btn btn-sm w-100"
                           style="background:#25D366;color:#fff;border:none;
                                  border-radius:8px;padding:8px 16px;
                                  font-weight:600;font-size:.85rem;
                                  display:flex;align-items:center;justify-content:center;gap:7px">
                            <i class="bi bi-whatsapp" style="font-size:1rem"></i>
                            Gabung Grup WA Informasi PPDB
                            <span style="opacity:.75;font-size:.75rem;font-weight:400">(Semua Jenjang)</span>
                        </a>
                    </div>
                    @endif

                    {{-- Tombol WA JENJANG: muncul setelah lulus --}}
                    @if($s5_lulus && $linkWaJenjang)
                    <div class="mb-2">
                        <a href="{{ $linkWaJenjang }}" target="_blank"
                           class="btn btn-sm w-100"
                           style="background:#128C7E;color:#fff;border:none;
                                  border-radius:8px;padding:8px 16px;
                                  font-weight:600;font-size:.85rem;
                                  display:flex;align-items:center;justify-content:center;gap:7px">
                            <i class="bi bi-whatsapp" style="font-size:1rem"></i>
                            Gabung Grup WA {{ $pdft->jenjang }}
                            <span style="opacity:.75;font-size:.75rem;font-weight:400">(Khusus Peserta Lulus)</span>
                        </a>
                    </div>
                    @endif

                    {{-- ══════════════════════════════════════════
                         ACTION BUTTONS
                    ══════════════════════════════════════════ --}}
                    <div class="d-flex gap-2 flex-wrap mt-2">
                        @if($pdft->status === 'draft')
                            <a href="{{ route('user.pendaftaran.edit', $pdft) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i> Edit Formulir
                            </a>
                            <form action="{{ route('user.pendaftaran.submit', $pdft) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success"
                                    onclick="return confirm('Kirim pendaftaran? Data tidak bisa diubah setelah dikirim.')">
                                    <i class="bi bi-send me-1"></i> Kirim Pendaftaran
                                </button>
                            </form>
                        @endif

                        @if(in_array($pdft->status, ['submitted','review','lulus','tidak_lulus']))
                            <a href="{{ route('user.dokumen.show', $pdft) }}"
                               class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-folder me-1"></i> Dokumen
                            </a>
                            <a href="{{ route('user.pembayaran.show', $pdft) }}"
                               class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-credit-card me-1"></i> Bukti Pembayaran
                            </a>
                        @endif

                        @if(in_array($pdft->status, ['submitted','review','lulus','tidak_lulus']))
                            <a href="{{ route('user.pendaftaran.status', $pdft) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-info-circle me-1"></i> Lihat Status
                            </a>
                        @endif

                        @if($pdft->status === 'lulus')
                            <a href="{{ route('user.daftar_ulang.show', $pdft) }}"
                               class="btn btn-sm btn-success">
                                <i class="bi bi-star me-1"></i> Daftar Ulang
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Footer: info status singkat --}}
                <div class="card-footer bg-transparent">
                    <div class="d-flex flex-wrap gap-3">
                        <small class="text-muted">
                            <i class="bi bi-credit-card me-1"></i> Pembayaran:
                            @if($pdft->pembayaran)
                                @if($pdft->pembayaran->status_verifikasi === 'diterima')
                                    <span class="text-success">Diterima ✓</span>
                                @elseif($pdft->pembayaran->status_verifikasi === 'ditolak')
                                    <span class="text-danger">Ditolak ✗</span>
                                @else
                                    <span class="text-warning">Menunggu Verifikasi</span>
                                @endif
                            @else
                                <span class="text-secondary">Belum Upload</span>
                            @endif
                        </small>

                        {{-- Info WA yang sudah bisa diakses --}}
                        @if($s2_done)
                        <small>
                            <i class="bi bi-whatsapp" style="color:#25D366"></i>
                            Grup WA Umum:
                            @if($linkWaUmum)
                                <a href="{{ $linkWaUmum }}" target="_blank"
                                   style="color:#25D366;font-weight:600;text-decoration:none">
                                    Bergabung →
                                </a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </small>
                        @endif

                        @if($s5_lulus)
                        <small>
                            <i class="bi bi-whatsapp" style="color:#128C7E"></i>
                            Grup WA {{ $pdft->jenjang }}:
                            @if($linkWaJenjang)
                                <a href="{{ $linkWaJenjang }}" target="_blank"
                                   style="color:#128C7E;font-weight:600;text-decoration:none">
                                    Bergabung →
                                </a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </small>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
