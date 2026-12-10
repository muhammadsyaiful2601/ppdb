@extends('layouts.app')
@section('title', 'Status Pendaftaran')

@push('styles')
<style>
    .tl-item { display: flex; position: relative; }
    .tl-line { position: absolute; left: 12px; top: 28px; bottom: 0; width: 2px; background: #e2e8f0; }
    .tl-item.tl-done:not(:last-child) .tl-line { background: #059669; }
    .tl-circle {
        position: relative; z-index: 1; display: flex; width: 26px; height: 26px;
        flex: 0 0 26px; align-items: center; justify-content: center; margin-top: 2px;
        border-radius: 9999px; font-size: .72rem; font-weight: 700;
    }
    .tl-circle.done { background: #059669; color: white; }
    .tl-circle.active { border: 2px solid #059669; background: white; color: #047857; }
    .tl-circle.waiting { border: 2px solid #f59e0b; background: #fffbeb; color: #b45309; }
    .tl-circle.locked { border: 2px solid #e2e8f0; background: #f8fafc; color: #94a3b8; }
    .tl-body { flex: 1; margin-left: 12px; padding-bottom: 20px; }
    .tl-label { margin-bottom: 3px; font-size: .875rem; font-weight: 600; line-height: 1.3; }
    .tl-label.done, .tl-label.active { color: #047857; }
    .tl-label.waiting { color: #b45309; }
    .tl-label.locked { color: #94a3b8; }
</style>
@endpush

@section('content')
    @php
        $statusBannerClass = match($pendaftaran->status) {
            'lulus' => 'border-emerald-500 bg-emerald-50',
            'tidak_lulus' => 'border-rose-500 bg-rose-50',
            'review' => 'border-amber-500 bg-amber-50',
            default => 'border-sky-500 bg-sky-50',
        };
        $statusTextClass = match($pendaftaran->status) {
            'lulus' => 'text-emerald-800',
            'tidak_lulus' => 'text-rose-800',
            'review' => 'text-amber-800',
            default => 'text-sky-800',
        };
        $pendaftaran->load('dokumens');
        $kelengkapan = \App\Models\DokumenPendaftaran::cekKelengkapan($pendaftaran);
    @endphp

    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Pendaftaran Saya</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Status Pendaftaran</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $pendaftaran->nama_siswa }} <span class="mx-1">·</span> {{ $pendaftaran->jenjang }} <span class="mx-1">·</span> #{{ $pendaftaran->nomor_pendaftaran }}</p>
        </div>
        <a href="{{ route('user.pendaftaran.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Kembali
        </a>
    </div>

    <section class="mb-5 flex flex-col gap-4 rounded-xl border border-slate-200 border-l-4 p-5 shadow-xs sm:flex-row sm:items-center {{ $statusBannerClass }}">
        <div class="min-w-0 flex-1">
            <span class="text-xs font-semibold uppercase tracking-wide {{ $statusTextClass }}">Status Pendaftaran</span>
            <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $pendaftaran->labelStatus() }}</h2>
            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                @if($pendaftaran->status === 'draft')
                    Formulir belum dikirim. Segera lengkapi data dan kirim pendaftaran.
                @elseif($pendaftaran->status === 'submitted')
                    Formulir dikirim. Selesaikan pembayaran untuk melanjutkan proses seleksi.
                @elseif($pendaftaran->status === 'review')
                    Data sedang diverifikasi panitia PPDB. Mohon tunggu pengumuman.
                @elseif($pendaftaran->status === 'lulus')
                    Selamat! Ananda dinyatakan LULUS. Segera konfirmasi daftar ulang dan gabung Grup WA jenjang.
                @else
                    Mohon maaf, ananda belum berhasil dalam seleksi kali ini. Tetap semangat!
                @endif
            </p>
        </div>
        @if($pendaftaran->status === 'lulus')
            <a href="{{ route('user.daftar_ulang.show', $pendaftaran) }}"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-700">
                Daftar Ulang
            </a>
        @endif
    </section>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Alur Pendaftaran</h2>
                <p class="mt-1 text-xs text-slate-500">Pantau tahapan pendaftaran ananda.</p>
            </div>
            <div class="p-5">
                @php
                    $s1_done  = $pendaftaran->status !== 'draft';
                    $s2_done  = $pendaftaran->pembayaran?->status_verifikasi === 'diterima';
                    $s2_wait  = $pendaftaran->pembayaran && $pendaftaran->pembayaran->status_verifikasi === 'menunggu';
                    $s5_done  = in_array($pendaftaran->status, ['lulus','tidak_lulus']);
                    $s5_lulus = $pendaftaran->status === 'lulus';
                    $s6_done  = $pendaftaran->daftarUlang?->sudah_daftar_ulang;
                    $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
                    $linkWaJenjang = \App\Models\PengaturanSpmb::where('jenjang', $pendaftaran->jenjang)->value('link_grup_wa');

                    $timeline = [];
                    $timeline[] = [
                        'no' => 1,
                        'label' => 'Register & Login',
                        'status' => 'done',
                        'info' => 'Akun terdaftar sejak ' . $pendaftaran->created_at->format('d M Y'),
                        'link' => null,
                        'extra' => null,
                    ];
                    $timeline[] = [
                        'no' => 2,
                        'label' => 'Isi Formulir Pendaftaran',
                        'status' => 'done',
                        'info' => 'Formulir sudah diisi pada ' . $pendaftaran->created_at->format('d M Y'),
                        'link' => route('user.pendaftaran.edit', $pendaftaran),
                        'extra' => null,
                    ];
                    $timeline[] = [
                        'no' => 3,
                        'label' => 'Kirim Pendaftaran',
                        'status' => $s1_done ? 'done' : 'active',
                        'info' => $s1_done ? 'Sudah dikirim' : 'Belum dikirim',
                        'link' => !$s1_done ? route('user.pendaftaran.edit', $pendaftaran) : null,
                        'extra' => null,
                    ];
                    $timeline[] = [
                        'no' => 4,
                        'label' => 'Upload Bukti & Grup WA Umum',
                        'status' => $s2_done ? 'done' : ($s2_wait ? 'waiting' : ($s1_done ? 'active' : 'locked')),
                        'info' => !$pendaftaran->pembayaran
                            ? 'Belum upload bukti pembayaran'
                            : match($pendaftaran->pembayaran->status_verifikasi) {
                                'diterima' => 'Diterima — Grup WA Umum tersedia',
                                'ditolak' => 'Ditolak — silakan upload ulang',
                                default => 'Menunggu verifikasi admin',
                            },
                        'link' => $s1_done ? route('user.pembayaran.show', $pendaftaran) : null,
                        'extra' => $s2_done ? 'wa_umum' : null,
                    ];
                    $timeline[] = [
                        'no' => 5,
                        'label' => 'Pengumuman Hasil Seleksi',
                        'status' => $s5_done ? 'done' : ($s2_done ? 'waiting' : 'locked'),
                        'info' => $s5_lulus ? 'LULUS' : ($s5_done ? 'Tidak Lulus' : 'Belum diumumkan'),
                        'link' => null,
                        'extra' => null,
                    ];
                    $timeline[] = [
                        'no' => 6,
                        'label' => 'Daftar Ulang & WA Jenjang',
                        'status' => $s6_done ? 'done' : ($s5_lulus ? 'active' : 'locked'),
                        'info' => !$s5_lulus ? 'Hanya untuk peserta yang lulus' : ($s6_done ? 'Sudah konfirmasi' : 'Belum dikonfirmasi'),
                        'link' => $s5_lulus ? route('user.daftar_ulang.show', $pendaftaran) : null,
                        'extra' => $s5_lulus ? 'wa_jenjang' : null,
                    ];
                @endphp

                <div>
                    @foreach($timeline as $i => $step)
                        @php
                            $isLast = $i === count($timeline) - 1;
                            $sc = $step['status'];
                        @endphp
                        <div class="tl-item tl-{{ $sc }}">
                            @if(!$isLast)
                                <div class="tl-line"></div>
                            @endif
                            <div class="tl-circle {{ $sc }}">
                                @if($sc === 'done')
                                    <span aria-hidden="true">✓</span>
                                    <span class="sr-only">Selesai</span>
                                @elseif($sc === 'waiting')
                                    <span aria-hidden="true">…</span>
                                    <span class="sr-only">Menunggu</span>
                                @else
                                    {{ $step['no'] }}
                                @endif
                            </div>
                            <div class="tl-body">
                                <div class="tl-label {{ $sc }}">{{ $step['label'] }}</div>
                                <p class="text-xs leading-relaxed text-slate-500">{{ $step['info'] }}</p>
                                @if($step['link'])
                                    <a href="{{ $step['link'] }}" class="mt-1 inline-flex text-xs font-medium text-emerald-700 hover:text-emerald-800">Lihat langkah <span class="ml-1" aria-hidden="true">→</span></a>
                                @endif

                                @if($step['extra'] === 'wa_umum' && $linkWaUmum)
                                    <a href="{{ $linkWaUmum }}" target="_blank" rel="noopener noreferrer"
                                        class="mt-2 inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                        Gabung Grup WA Umum
                                    </a>
                                @elseif($step['extra'] === 'wa_umum' && !$linkWaUmum)
                                    <p class="mt-1 text-xs text-slate-500">Link WA Umum belum tersedia — hubungi panitia.</p>
                                @endif

                                @if($step['extra'] === 'wa_jenjang' && $linkWaJenjang)
                                    <a href="{{ $linkWaJenjang }}" target="_blank" rel="noopener noreferrer"
                                        class="mt-2 inline-flex items-center rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-800">
                                        Gabung Grup WA {{ $pendaftaran->jenjang }}
                                    </a>
                                @elseif($step['extra'] === 'wa_jenjang' && !$linkWaJenjang)
                                    <p class="mt-1 text-xs text-slate-500">Link WA {{ $pendaftaran->jenjang }} belum tersedia — hubungi panitia.</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="space-y-5 xl:col-span-3">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Ringkasan Data</h2>
                </div>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-4 p-5 sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nama Siswa</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->nama_siswa }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Jenjang</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->jenjang }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal Lahir</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->tanggal_lahir->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-slate-500">No. HP Orang Tua</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->no_hp_ortu }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Nama Ayah</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->nama_ayah }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Nama Ibu</dt><dd class="mt-1 text-sm font-semibold text-slate-900">{{ $pendaftaran->nama_ibu }}</dd></div>
                </dl>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Status Dokumen</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $kelengkapan['total_selesai'] }} dari {{ $kelengkapan['total_wajib'] }} dokumen wajib diterima.</p>
                    </div>
                    <a href="{{ route('user.dokumen.show', $pendaftaran) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                        Kelola Dokumen
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($kelengkapan['detail'] as $item)
                        @php
                            $st = $item['status'];
                            $docStatusClass = match($st) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                'menunggu' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-50 text-slate-600',
                            };
                            $docStatusLabel = match($st) {
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                                'menunggu' => 'Menunggu',
                                default => 'Belum Upload',
                            };
                        @endphp
                        <div class="flex items-center justify-between gap-3 px-5 py-3">
                            <span class="text-sm font-medium text-slate-700">
                                {{ $item['info']['label'] }}
                                @if($item['info']['opsional'])
                                    <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Opsional</span>
                                @endif
                            </span>
                            <span class="inline-flex shrink-0 rounded-full border px-2.5 py-1 text-xs font-medium {{ $docStatusClass }}">{{ $docStatusLabel }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            @if($pendaftaran->hasilSeleksi && in_array($pendaftaran->status, ['lulus','tidak_lulus']))
                @php
                    $hasilClass = $pendaftaran->status === 'lulus' ? 'border-emerald-500' : 'border-rose-500';
                    $nilaiClass = $pendaftaran->status === 'lulus' ? 'text-emerald-700' : 'text-rose-700';
                @endphp
                <section class="overflow-hidden rounded-xl border border-slate-200 border-l-4 bg-white shadow-xs {{ $hasilClass }}">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Hasil Seleksi</h2>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-3 gap-3 text-center">
                            @if($pendaftaran->hasilSeleksi->nilai_kuis !== null)
                                <div><div class="text-2xl font-bold {{ $nilaiClass }}">{{ $pendaftaran->hasilSeleksi->nilai_kuis }}</div><p class="mt-1 text-xs text-slate-500">Nilai Ujian</p></div>
                            @endif
                            @if($pendaftaran->hasilSeleksi->nilai_wawancara !== null)
                                <div><div class="text-2xl font-bold {{ $nilaiClass }}">{{ $pendaftaran->hasilSeleksi->nilai_wawancara }}</div><p class="mt-1 text-xs text-slate-500">Nilai Wawancara</p></div>
                            @endif
                            @if($pendaftaran->hasilSeleksi->nilai_akhir !== null)
                                <div><div class="text-2xl font-bold {{ $nilaiClass }}">{{ $pendaftaran->hasilSeleksi->nilai_akhir }}</div><p class="mt-1 text-xs text-slate-500">Nilai Akhir</p></div>
                            @endif
                        </div>
                        @if($pendaftaran->hasilSeleksi->catatan)
                            <p class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <span class="font-semibold">Catatan Panitia:</span> {{ $pendaftaran->hasilSeleksi->catatan }}
                            </p>
                        @endif
                    </div>
                </section>
            @endif

            @if($pendaftaran->notifikasis->count() > 0)
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Notifikasi Terkait</h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($pendaftaran->notifikasis->take(5) as $notif)
                            <article class="p-4 {{ !$notif->sudah_dibaca ? 'bg-emerald-50/50' : '' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-slate-900">
                                            @if(!$notif->sudah_dibaca)
                                                <span class="mr-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">BARU</span>
                                            @endif
                                            {{ $notif->judul }}
                                        </h3>
                                        <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $notif->pesan }}</p>
                                    </div>
                                    <time class="shrink-0 text-xs text-slate-500">{{ $notif->created_at->diffForHumans() }}</time>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    @if($pendaftaran->notifikasis->count() > 5)
                        <div class="border-t border-slate-100 p-4 text-center">
                            <a href="{{ route('user.notifikasi.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Lihat Semua Notifikasi</a>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>
@endsection
