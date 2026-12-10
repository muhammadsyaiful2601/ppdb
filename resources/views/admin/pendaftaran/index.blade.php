@extends('layouts.app')
@section('title', 'Data Pendaftar')

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Data Pendaftar PPDB</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola dan verifikasi seluruh data calon siswa yang mendaftar</p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        <a href="{{ route('admin.export-excel') }}"
           class="inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-xs">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Export Excel
        </a>
    </div>
</div>

{{-- ── FILTER & SEARCH ── --}}
<form method="GET" action="{{ route('admin.pendaftaran.index') }}"
      class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4 items-end">

        {{-- Search --}}
        <div class="sm:col-span-2 lg:col-span-5">
            <label for="search" class="block text-xs font-medium text-slate-600 mb-1.5">Cari Nama / No. Pendaftaran</label>
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Ketik nama atau nomor pendaftaran..."
                       class="w-full border border-slate-300 rounded-lg pl-9 pr-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition">
            </div>
        </div>

        {{-- Jenjang --}}
        <div class="lg:col-span-3">
            <label for="jenjang" class="block text-xs font-medium text-slate-600 mb-1.5">Jenjang</label>
            <select id="jenjang" name="jenjang"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition">
                <option value="">Semua Jenjang</option>
                @foreach(['SDIT'] as $j)
                <option value="{{ $j }}" {{ request('jenjang') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div class="lg:col-span-2">
            <label for="status" class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
            <select id="status" name="status"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Belum Lengkap</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="review" {{ request('status') === 'review' ? 'selected' : '' }}>Review</option>
                <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                <option value="tidak_lulus" {{ request('status') === 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
            </select>
        </div>

        {{-- Actions --}}
        <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                Filter
            </button>
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="flex-1 inline-flex items-center justify-center gap-2 border border-slate-300 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Reset
            </a>
        </div>

    </div>
</form>

{{-- ── TABEL DATA PENDAFTAR ── --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">No</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">No. Pendaftaran</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Nama Siswa</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Jenjang</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Orang Tua / WA</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Pembayaran</th>
                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="px-4 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($pendaftarans as $i => $p)
                <tr class="hover:bg-slate-50/80 transition-colors">

                    {{-- No --}}
                    <td class="px-4 py-4 text-slate-500 whitespace-nowrap">
                        {{ $pendaftarans->firstItem() + $i }}
                    </td>

                    {{-- No. Pendaftaran --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="font-mono text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 rounded px-2 py-1">
                            {{ $p->nomor_pendaftaran }}
                        </span>
                    </td>

                    {{-- Nama Siswa --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="font-medium text-slate-900">{{ $p->nama_siswa }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $p->umurSiswa() }} tahun &bull; {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </div>
                    </td>

                    {{-- Jenjang --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100">
                            {{ $p->jenjang }}
                        </span>
                    </td>

                    {{-- Orang Tua / WA --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-slate-900">{{ $p->nama_ayah }}</div>
                        <a href="https://wa.me/{{ $p->no_hp_ortu }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 text-xs text-emerald-600 hover:text-emerald-700 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"></path>
                            </svg>
                            {{ $p->no_hp_ortu }}
                        </a>
                    </td>

                    {{-- Pembayaran --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        @if($p->pembayaran)
                            @if($p->pembayaran->status_verifikasi === 'diterima')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Diterima
                                </span>
                            @elseif($p->pembayaran->status_verifikasi === 'ditolak')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Menunggu
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Belum Upload
                            </span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        @php
                            $statusStyle = match($p->status) {
                                'submitted'   => 'bg-blue-50 text-blue-700 ring-blue-200',
                                'review'      => 'bg-amber-50 text-amber-700 ring-amber-200',
                                'lulus'       => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'tidak_lulus' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default       => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset {{ $statusStyle }}">
                            {{ $p->labelStatus() }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.pendaftaran.show', $p) }}" title="Detail"
                               aria-label="Lihat detail {{ $p->nama_siswa }}"
                               class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-slate-500 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>

                            <a href="{{ route('admin.notifikasi.create', $p) }}" title="Kirim Notifikasi"
                               aria-label="Kirim notifikasi ke {{ $p->nama_siswa }}"
                               class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-slate-500 hover:bg-amber-50 hover:text-amber-600 hover:border-amber-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                            </a>

                            <form action="{{ route('admin.pendaftaran.destroy', $p) }}" method="POST" class="inline-flex"
                                  onsubmit="return confirm('Hapus data {{ $p->nama_siswa }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus" aria-label="Hapus data {{ $p->nama_siswa }}"
                                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-slate-500 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <p class="text-sm font-semibold text-slate-900">Tidak ada data yang cocok dengan filter</p>
                        <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci atau reset filter untuk melihat semua data.</p>

                        @if (request()->filled('search') || request()->filled('jenjang') || request()->filled('status'))
                        <a href="{{ route('admin.pendaftaran.index') }}"
                           class="mt-4 inline-flex items-center gap-2 border border-slate-300 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <polyline points="1 4 1 10 7 10"></polyline>
                                <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                            </svg>
                            Reset Filter
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ── PAGINATION ── --}}
    @if($pendaftarans->hasPages())
    @php $pendaftarans->withQueryString(); @endphp
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-6 py-4 border-t border-slate-200 bg-white">
        <p class="text-sm text-slate-500">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ $pendaftarans->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-slate-700">{{ $pendaftarans->lastItem() }}</span>
            dari
            <span class="font-semibold text-slate-700">{{ $pendaftarans->total() }}</span>
            data
        </p>

        <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
            {{-- Previous --}}
            @if($pendaftarans->onFirstPage())
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed" aria-disabled="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </span>
            @else
                <a href="{{ $pendaftarans->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                   aria-label="Halaman sebelumnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach($pendaftarans->getUrlRange(max(1, $pendaftarans->currentPage() - 2), min($pendaftarans->lastPage(), $pendaftarans->currentPage() + 2)) as $page => $url)
                @if($page == $pendaftarans->currentPage())
                    <span class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg bg-emerald-600 border border-emerald-600 text-white text-sm font-semibold"
                          aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}"
                       class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next --}}
            @if($pendaftarans->hasMorePages())
                <a href="{{ $pendaftarans->nextPageUrl() }}" rel="next"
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

</div>

@endsection
