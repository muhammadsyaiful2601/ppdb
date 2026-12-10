@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    {{-- ══════════════════════════════
         PAGE HEADER
    ══════════════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold text-slate-900 break-words">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Dashboard PPDB SD IT Nurul Ummah Tigo Jangko &bull; Tahun Ajaran
                {{ date('Y') }}/{{ date('Y') + 1 }}
            </p>
        </div>
        <a href="{{ route('user.pendaftaran.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2.5 rounded-lg text-sm shadow-xs transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14"></path>
                <path d="M5 12h14"></path>
            </svg>
            Daftar Sekarang
        </a>
    </div>

    {{-- ══════════════════════════════
         NOTIFIKASI TERBARU
    ══════════════════════════════ --}}
    @if ($notifikasiTerbaru->count() > 0 && $notifTidakTerbaca > 0)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3.5 flex flex-wrap items-center gap-3 shadow-xs"
             role="alert">
            <span class="w-9 h-9 rounded-lg bg-amber-100 border border-amber-200 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                </svg>
            </span>
            <p class="text-sm text-amber-800 flex-1 min-w-0">
                Anda memiliki <strong class="font-semibold">{{ $notifTidakTerbaca }}</strong> notifikasi baru.
            </p>
            <a href="{{ route('user.notifikasi.index') }}"
               class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-3 py-2 rounded-lg transition shrink-0">
                Lihat
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"></path>
                </svg>
            </a>
        </div>
    @endif

    @if ($pendaftarans->isEmpty())
        {{-- ══════════════════════════════
             EMPTY STATE
        ══════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-12 text-center flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-5">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <path d="M14 2v6h6"></path>
                    <path d="M12 18v-6"></path>
                    <path d="M9 15h6"></path>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Pendaftaran</h2>
            <p class="text-sm text-slate-500 max-w-md mt-1.5 mb-6">
                Lengkapi formulir pendaftaran calon peserta didik baru secara online untuk memulai proses seleksi PPDB.
            </p>
            <a href="{{ route('user.pendaftaran.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl text-sm shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Mulai Pendaftaran
            </a>
        </div>
    @else
        {{-- ══════════════════════════════
             KARTU RINGKASAN PENDAFTARAN
        ══════════════════════════════ --}}
        <div class="space-y-4">
            @foreach ($pendaftarans as $pdft)
                @php
                    // ── Ambil link WA ──
                    $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
                    $linkWaJenjang = \App\Models\PengaturanSpmb::where('jenjang', $pdft->jenjang)
                        ->value('link_grup_wa');

                    // ── Status tiap langkah ──
                    $s1_done  = $pdft->status !== 'draft';
                    $s2_done  = $pdft->pembayaran?->status_verifikasi === 'diterima';
                    $s2_wait  = $pdft->pembayaran?->status_verifikasi === 'menunggu';
                    $s2_tolak = $pdft->pembayaran?->status_verifikasi === 'ditolak';
                    $adaHasil = in_array($pdft->status, ['lulus', 'tidak_lulus']);
                    $s5_lulus = $pdft->status === 'lulus';

                    // ── Badge status seleksi ──
                    $statusBadge = match ($pdft->status) {
                        'draft'        => ['label' => 'Draft', 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                        'submitted'    => ['label' => 'Terkirim', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
                        'review'       => ['label' => 'Sedang Diverifikasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                        'lulus'        => ['label' => 'Lulus', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                        'tidak_lulus'  => ['label' => 'Tidak Lulus', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                        default        => ['label' => ucfirst($pdft->status), 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                    };

                    // ── Badge status pembayaran ──
                    if ($s2_done) {
                        $bayarBadge = ['label' => 'Pembayaran Diterima', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'];
                    } elseif ($s2_wait) {
                        $bayarBadge = ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'];
                    } elseif ($s2_tolak) {
                        $bayarBadge = ['label' => 'Pembayaran Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500'];
                    } else {
                        $bayarBadge = ['label' => 'Belum Upload', 'class' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400'];
                    }

                    // ── State stepper ──
                    $stateFormulir = $s1_done ? 'done' : 'current';

                    if ($s2_done) {
                        $stateBayar = 'done';
                    } elseif ($s2_wait) {
                        $stateBayar = 'waiting';
                    } elseif ($s2_tolak) {
                        $stateBayar = 'issue';
                    } elseif ($pdft->status === 'draft') {
                        $stateBayar = 'pending';
                    } else {
                        $stateBayar = 'current';
                    }

                    $stateVerifikasi = $adaHasil ? 'done' : (($s2_done && in_array($pdft->status, ['submitted', 'review'])) ? 'current' : 'pending');
                    $statePengumuman = $adaHasil ? 'done' : 'pending';

                    $notes = [
                        'formulir' => $s1_done ? 'Terkirim' : 'Belum dikirim',
                        'bayar' => $s2_done ? 'Diterima' : ($s2_wait ? 'Menunggu...' : ($s2_tolak ? 'Ditolak' : ($pdft->status === 'draft' ? 'Terkunci' : 'Belum upload'))),
                        'verifikasi' => $adaHasil ? 'Selesai' : (($s2_done && in_array($pdft->status, ['submitted', 'review'])) ? 'Sedang diverifikasi' : 'Menunggu'),
                        'pengumuman' => $s5_lulus ? 'Lulus' : ($adaHasil ? 'Tidak lulus' : 'Belum tersedia'),
                    ];

                    $stepStyles = [
                        'done'    => ['circle' => 'bg-emerald-600 border-emerald-600 text-white', 'label' => 'text-slate-900', 'note' => 'text-emerald-600', 'line' => 'bg-emerald-500'],
                        'current' => ['circle' => 'bg-white border-emerald-600 text-emerald-600 ring-4 ring-emerald-50', 'label' => 'text-slate-900', 'note' => 'text-emerald-600', 'line' => 'bg-slate-200'],
                        'waiting' => ['circle' => 'bg-amber-50 border-amber-300 text-amber-600', 'label' => 'text-slate-900', 'note' => 'text-amber-600', 'line' => 'bg-slate-200'],
                        'issue'   => ['circle' => 'bg-rose-50 border-rose-300 text-rose-600', 'label' => 'text-slate-900', 'note' => 'text-rose-600', 'line' => 'bg-slate-200'],
                        'pending' => ['circle' => 'bg-slate-50 border-slate-200 text-slate-400', 'label' => 'text-slate-500', 'note' => 'text-slate-400', 'line' => 'bg-slate-200'],
                    ];

                    $steps = [
                        [
                            'name'   => 'Formulir',
                            'state'  => $stateFormulir,
                            'note'   => $notes['formulir'],
                            'svg'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><path d="M16 13H8"></path><path d="M16 17H8"></path>',
                        ],
                        [
                            'name'   => 'Pembayaran',
                            'state'  => $stateBayar,
                            'note'   => $notes['bayar'],
                            'svg'    => '<rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path>',
                        ],
                        [
                            'name'   => 'Verifikasi',
                            'state'  => $stateVerifikasi,
                            'note'   => $notes['verifikasi'],
                            'svg'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path>',
                        ],
                        [
                            'name'   => 'Pengumuman',
                            'state'  => $statePengumuman,
                            'note'   => $notes['pengumuman'],
                            'svg'    => '<path d="m3 11 18-5v12L3 14v-3z"></path><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>',
                        ],
                    ];
                @endphp

                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    {{-- Header kartu --}}
                    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-xs font-semibold">
                                    {{ $pdft->jenjang }}
                                </span>
                                <span class="font-mono font-semibold text-xs text-slate-400">
                                    #{{ $pdft->nomor_pendaftaran }}
                                </span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 mt-1.5 break-words">
                                {{ $pdft->nama_siswa }}
                            </h2>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $bayarBadge['class'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $bayarBadge['dot'] }}"></span>
                                {{ $bayarBadge['label'] }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-semibold {{ $statusBadge['class'] }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Progress stepper --}}
                    <div class="px-5 pt-6 pb-2">
                        <div class="grid grid-cols-4 gap-1 sm:gap-2">
                            @foreach ($steps as $i => $step)
                                @php $st = $stepStyles[$step['state']]; @endphp
                                <div class="relative flex flex-col items-center text-center">
                                    @if ($i < count($steps) - 1)
                                        <span class="hidden sm:block absolute top-5 left-1/2 w-full h-0.5 {{ $st['line'] }}" aria-hidden="true"></span>
                                    @endif
                                    <span class="relative z-10 w-10 h-10 rounded-full border-2 flex items-center justify-center {{ $st['circle'] }}">
                                        @if ($step['state'] === 'done')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.25"
                                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="m5 12 5 5L20 7"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                {!! $step['svg'] !!}
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="mt-2 text-[11px] sm:text-xs font-semibold {{ $st['label'] }}">
                                        {{ $step['name'] }}
                                    </span>
                                    <span class="mt-0.5 text-[10px] sm:text-[11px] leading-tight {{ $st['note'] }}">
                                        {{ $step['note'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tombol WhatsApp (sesuai tahap) --}}
                    @if (($s2_done && $linkWaUmum) || ($s5_lulus && $linkWaJenjang))
                        <div class="px-5 pt-4 space-y-2">
                            @if ($s2_done && $linkWaUmum)
                                <a href="{{ $linkWaUmum }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                        <path d="M8 12h.01"></path>
                                        <path d="M12 12h.01"></path>
                                        <path d="M16 12h.01"></path>
                                    </svg>
                                    Gabung Grup WA Informasi PPDB
                                    <span class="text-emerald-100 text-xs font-normal">(Semua Jenjang)</span>
                                </a>
                            @endif

                            @if ($s5_lulus && $linkWaJenjang)
                                <a href="{{ $linkWaJenjang }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-center gap-2 w-full bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                        <path d="M8 12h.01"></path>
                                        <path d="M12 12h.01"></path>
                                        <path d="M16 12h.01"></path>
                                    </svg>
                                    Gabung Grup WA {{ $pdft->jenjang }}
                                    <span class="text-teal-100 text-xs font-normal">(Khusus Peserta Lulus)</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    {{-- Tombol aksi --}}
                    <div class="px-5 py-4 flex flex-wrap gap-2">
                        @if ($pdft->status === 'draft')
                            <a href="{{ route('user.pendaftaran.edit', $pdft) }}"
                               class="inline-flex items-center gap-2 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                </svg>
                                Edit Formulir
                            </a>
                            <form action="{{ route('user.pendaftaran.submit', $pdft) }}" method="POST" class="inline-flex">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Kirim pendaftaran? Data tidak bisa diubah setelah dikirim.')"
                                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m22 2-7 20-4-9-9-4Z"></path>
                                        <path d="M22 2 11 13"></path>
                                    </svg>
                                    Kirim Pendaftaran
                                </button>
                            </form>
                        @endif

                        @if (in_array($pdft->status, ['submitted', 'review', 'lulus', 'tidak_lulus']))
                            <a href="{{ route('user.dokumen.show', $pdft) }}"
                               class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
                                </svg>
                                Dokumen
                            </a>
                            <a href="{{ route('user.pembayaran.show', $pdft) }}"
                               class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium px-4 py-2.5 rounded-lg transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                    <path d="M2 10h20"></path>
                                </svg>
                                Bukti Pembayaran
                            </a>
                        @endif

                        @if ($s1_done)
                            <a href="{{ route('user.pendaftaran.status', $pdft) }}"
                               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 11v5"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                Lihat Detail Pendaftaran
                            </a>
                        @endif

                        @if ($pdft->status === 'lulus')
                            <a href="{{ route('user.daftar_ulang.show', $pdft) }}"
                               class="inline-flex items-center gap-2 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9Z"></path>
                                </svg>
                                Daftar Ulang
                            </a>
                        @endif
                    </div>

                    {{-- Footer: ringkasan pembayaran & akses WA --}}
                    <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <path d="M2 10h20"></path>
                            </svg>
                            Pembayaran:
                            @if ($pdft->pembayaran)
                                @if ($s2_done)
                                    <span class="font-semibold text-emerald-600">Diterima</span>
                                @elseif ($s2_tolak)
                                    <span class="font-semibold text-rose-600">Ditolak</span>
                                @else
                                    <span class="font-semibold text-amber-600">Menunggu Verifikasi</span>
                                @endif
                            @else
                                <span class="font-semibold text-slate-400">Belum Upload</span>
                            @endif
                        </span>

                        @if ($s2_done)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                    <path d="M8 12h.01"></path>
                                    <path d="M12 12h.01"></path>
                                    <path d="M16 12h.01"></path>
                                </svg>
                                Grup WA Umum:
                                @if ($linkWaUmum)
                                    <a href="{{ $linkWaUmum }}" target="_blank" rel="noopener"
                                       class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                                        Bergabung &rarr;
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum tersedia</span>
                                @endif
                            </span>
                        @endif

                        @if ($s5_lulus)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                    <path d="M8 12h.01"></path>
                                    <path d="M12 12h.01"></path>
                                    <path d="M16 12h.01"></path>
                                </svg>
                                Grup WA {{ $pdft->jenjang }}:
                                @if ($linkWaJenjang)
                                    <a href="{{ $linkWaJenjang }}" target="_blank" rel="noopener"
                                       class="font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                                        Bergabung &rarr;
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum tersedia</span>
                                @endif
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
