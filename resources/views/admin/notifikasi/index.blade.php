@extends('layouts.app')
@section('title', 'Riwayat Notifikasi')

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Notifikasi Terkirim</h1>
        <p class="text-sm text-slate-500 mt-1">Semua notifikasi WhatsApp / Email yang dikirimkan ke calon siswa</p>
    </div>

    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        Total Terkirim: {{ $notifikasis->total() }}
    </span>
</div>

@if (!$notifikasis->isEmpty())

{{-- ── FILTER & SEARCH ── --}}
<form method="GET" action="{{ route('admin.notifikasi.index') }}"
      class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4 items-end">

        <div class="sm:col-span-2 lg:col-span-6">
            <label for="search" class="block text-xs font-medium text-slate-600 mb-1.5">Cari Nama / Email / Judul</label>
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Ketik nama, email, atau judul notifikasi..."
                       class="w-full border border-slate-300 rounded-lg pl-9 pr-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
            </div>
        </div>

        <div class="sm:col-span-2 lg:col-span-3">
            <label for="tipe" class="block text-xs font-medium text-slate-600 mb-1.5">Tipe Notifikasi</label>
            <select id="tipe" name="tipe"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                <option value="">Semua Tipe</option>
                @foreach (['info', 'pembayaran', 'hasil_seleksi', 'daftar_ulang', 'umum'] as $t)
                    <option value="{{ $t }}" {{ request('tipe') === $t ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $t)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 lg:col-span-3 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                Filter
            </button>
            <a href="{{ route('admin.notifikasi.index') }}"
               class="flex-1 inline-flex items-center justify-center gap-2 border border-slate-300 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Reset
            </a>
        </div>

    </div>
</form>

@endif

{{-- ── DAFTAR NOTIFIKASI ── --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

    @if ($notifikasis->isEmpty())

        {{-- Empty state ── --}}
        <div class="py-20 px-6 text-center flex flex-col items-center justify-center">
            <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </div>
            <h2 class="text-base font-semibold text-slate-900">Belum Ada Notifikasi</h2>
            <p class="text-sm text-slate-500 max-w-sm mt-1">Notifikasi yang Anda kirim ke user akan tampil secara otomatis di sini.</p>
        </div>

    @else

        <div class="divide-y divide-slate-100">
            @foreach ($notifikasis as $notif)
            <div class="p-5 hover:bg-slate-50/80 transition-colors">
                <div class="flex items-start gap-4">

                    {{-- Icon --}}
                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">

                        {{-- Penerima + waktu + status kirim --}}
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $notif->user?->name ?? 'User tidak ditemukan' }}
                                </p>

                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    @if ($notif->user?->no_hp)
                                    <a href="https://wa.me/{{ $notif->user->no_hp }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 hover:text-emerald-600 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"></path>
                                        </svg>
                                        {{ $notif->user->no_hp }}
                                    </a>
                                    @endif

                                    @if ($notif->user?->email)
                                    <span class="inline-flex items-center gap-1 min-w-0">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <span class="truncate">{{ $notif->user->email }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-start sm:items-end gap-2 shrink-0">
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Terkirim
                                </span>
                                <span class="text-xs text-slate-400 whitespace-nowrap">
                                    {{ $notif->created_at->format('d M Y') }} &bull; {{ $notif->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>

                        {{-- Judul & isi pesan --}}
                        <div class="mt-3">
                            <p class="text-sm font-medium text-slate-900">{{ $notif->judul }}</p>
                            <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $notif->pesan }}</p>
                        </div>

                        {{-- Meta: tipe, status baca, pendaftaran --}}
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @php
                                $tipeStyle = match($notif->tipe) {
                                    'pembayaran'    => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'hasil_seleksi' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'daftar_ulang'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                    default         => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $tipeStyle }}">
                                {{ ucfirst(str_replace('_', ' ', $notif->tipe)) }}
                            </span>

                            @if ($notif->sudah_dibaca)
                                <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <polyline points="17 6 9 18 3 12"></polyline>
                                    </svg>
                                    Dibaca{{ $notif->dibaca_at ? ' ' . $notif->dibaca_at->format('d M H:i') : '' }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-slate-50 text-slate-500 border border-slate-200 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Belum Dibaca
                                </span>
                            @endif

                            @if ($notif->pendaftaran)
                                <a href="{{ route('admin.pendaftaran.show', $notif->pendaftaran) }}"
                                   class="sm:ml-auto inline-flex items-center gap-1 text-xs font-medium text-emerald-600 hover:text-emerald-700 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    {{ $notif->pendaftaran->nama_siswa }}
                                    <span class="text-emerald-400">&bull;</span>
                                    <span class="font-mono font-normal">{{ $notif->pendaftaran->nomor_pendaftaran }}</span>
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($notifikasis->hasPages())
        @php $notifikasis->withQueryString(); @endphp
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-t border-slate-200 bg-white">
            <p class="text-sm text-slate-500">
                Menampilkan
                <span class="font-semibold text-slate-700">{{ $notifikasis->firstItem() }}</span>
                &ndash;
                <span class="font-semibold text-slate-700">{{ $notifikasis->lastItem() }}</span>
                dari
                <span class="font-semibold text-slate-700">{{ $notifikasis->total() }}</span>
                notifikasi
            </p>

            <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
                @if ($notifikasis->onFirstPage())
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed" aria-disabled="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </span>
                @else
                    <a href="{{ $notifikasis->previousPageUrl() }}" rel="prev"
                       class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                       aria-label="Halaman sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </a>
                @endif

                @foreach ($notifikasis->getUrlRange(max(1, $notifikasis->currentPage() - 2), min($notifikasis->lastPage(), $notifikasis->currentPage() + 2)) as $page => $url)
                    @if ($page == $notifikasis->currentPage())
                        <span class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg bg-emerald-600 border border-emerald-600 text-white text-sm font-semibold"
                              aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if ($notifikasis->hasMorePages())
                    <a href="{{ $notifikasis->nextPageUrl() }}" rel="next"
                       class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                       aria-label="Halaman berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </a>
                @else
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed" aria-disabled="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </span>
                @endif
            </nav>
        </div>
        @endif

    @endif

</div>

@if (!$notifikasis->isEmpty())
{{-- ── RINGKASAN STATISTIK ── --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
        <p class="text-2xl font-bold text-emerald-700">{{ $notifikasis->total() }}</p>
        <p class="text-xs text-slate-500 mt-1">Total Terkirim</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
        <p class="text-2xl font-bold text-slate-900">{{ $notifikasis->getCollection()->where('sudah_dibaca', true)->count() }}</p>
        <p class="text-xs text-slate-500 mt-1">Sudah Dibaca (halaman ini)</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
        <p class="text-2xl font-bold text-amber-600">{{ $notifikasis->getCollection()->where('sudah_dibaca', false)->count() }}</p>
        <p class="text-xs text-slate-500 mt-1">Belum Dibaca (halaman ini)</p>
    </div>
</div>
@endif

@endsection
