@extends('layouts.app')
@section('title', 'Preview Pendaftaran')

@section('content')
    {{-- ═════════════════════════════════════════════════════
         HEADER HALAMAN
    ══════════════════════════════════════════════════ --}}
    <div class="flex justify-between items-center mb-6">
        <div class="min-w-0">
            <h2 class="text-2xl font-bold text-slate-900">Preview Pendaftaran</h2>
            <p class="text-sm text-slate-500 mt-1">
                Periksa kembali seluruh data dan berkas sebelum mengirim pendaftaran
            </p>
        </div>
        <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 rounded-lg text-sm shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
            </svg>
            Edit Data
        </a>
    </div>

    {{-- ══════════════════════════════════════════════════════
         BANNER PERINGATAN
    ═════════════════════════════════════════════════════ --}}
    <div class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm mb-6">
        <svg class="w-5 h-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.75"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <div>
            <strong class="text-amber-900">Perhatian:</strong> Setelah dikirim, data pendaftaran
            <strong class="text-amber-900">tidak dapat diubah lagi</strong>. Periksa kembali semua data sebelum
            menekan tombol Kirim.
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         DATA CALON SISWA
    ═════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"></path>
            </svg>
            <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Data Calon Siswa</h3>
        </div>
        <div class="divide-y divide-slate-100">
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nama Lengkap</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->nama_siswa }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Jenis Kelamin</span>
                    <span class="font-medium text-slate-800 text-right">
                        {{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Tanggal Lahir</span>
                    <span class="font-medium text-slate-800 text-right">
                        {{ $pendaftaran->tanggal_lahir?->format('d F Y') }}
                    </span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Tempat Lahir</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->tempat_lahir ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Agama</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->agama ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Jenjang Dipilih</span>
                    <span class="font-medium text-slate-800 text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $pendaftaran->jenjang }}
                        </span>
                    </span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Asal Sekolah</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Alamat</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->alamat ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- ══════════════════════════════════════════════════════
         DATA ORANG TUA / WALI
    ═════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Data Orang Tua / Wali</h3>
        </div>
        <div class="divide-y divide-slate-100">
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nama Ayah</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->nama_ayah ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nama Ibu</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->nama_ibu ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Pekerjaan Ayah</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Pekerjaan Ibu</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</span>
                </div>
            </div>
            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">No. HP / WA</span>
                    <span class="font-medium text-slate-800 text-right">{{ $pendaftaran->no_hp_ortu }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         BERKAS YANG DIIUNGGAH
    ═════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
            </svg>
            <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Berkas yang Diupload</h3>
        </div>
        <div class="px-4 pb-4">
            @forelse($pendaftaran->dokumens as $dok)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="border border-slate-200 rounded-xl p-3 flex items-center gap-3">
                    <div class="shrink-0 w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="m9 15 2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-medium text-slate-800 text-sm truncate">
                            {{ ucfirst(str_replace('_', ' ', $dok->jenis_dokumen)) }}
                        </div>
                        <div class="text-xs text-slate-500 truncate">{{ $dok->nama_file_asli }}</div>
                        @if ($dok->ukuranFormat() !== '-')
                            <div class="text-xs text-slate-400 mt-0.5">{{ $dok->ukuranFormat() }}</div>
                        @endif
                    </div>
                    <a href="{{ $dok->urlFile() }}" target="_blank" rel="noopener"
                       class="shrink-0 text-emerald-600 hover:text-emerald-700 font-semibold text-sm underline-offset-4 hover:underline">
                        Lihat Berkas
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-10">
                <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
                </svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada berkas yang diupload</p>
                <p class="mt-2">
                    <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}"
                       class="text-emerald-600 hover:text-emerald-700 font-semibold underline-offset-4 hover:underline">
                        Upload sekarang
                    </a>
                </p>
            </div>
            @endforelse
        </div>
    </div>
    {{-- ══════════════════════════════════════════════════════
         BAR AKSI
    ═════════════════════════════════════════════════════ --}}
    <div class="mt-6 pt-6 border-t border-slate-200 flex items-center justify-end gap-3">
        <a href="{{ route('user.pendaftaran.edit', $pendaftaran) }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium px-5 py-2.5 rounded-lg text-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
            </svg>
            Edit Data
        </a>
        <button type="button" onclick="konfirmasiKirim()"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m22 2-7 20-4-9-9-4Z"></path>
                <path d="M22 2 11 13"></path>
            </svg>
            Kirim Pendaftaran
        </button>
    </div>

    {{-- ════════════════════════════════════════════════════════
         MODAL KONFIRMASI KIRIM (tersembunyi secara default)
    ═════════════════════════════════════════════════════ --}}
    <div id="modalKirim"
         class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4"
         role="dialog" aria-modal="true" aria-labelledby="modalKirimTitle">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-xl border border-slate-200">
            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m5 12 5 5L20 7"></path>
                </svg>
            </div>
            <h3 id="modalKirimTitle" class="text-lg font-bold text-slate-900 mb-2">Kirim Pendaftaran?</h3>
            <p class="text-sm text-slate-500 mb-6">
                Setelah dikirim, data tidak dapat diubah lagi.<br>
                Pastikan semua data sudah benar.
            </p>
            <div class="grid grid-cols-2 gap-3 mt-6">
                <button type="button" onclick="tutupModalKirim()"
                        class="w-full bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium py-2.5 rounded-xl text-sm transition">
                    Periksa Lagi
                </button>
                <form action="{{ route('user.pendaftaran.submit', $pendaftaran) }}"
                      method="POST" onsubmit="tutupModalKirim()">
                    @csrf
                    <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow-xs transition">
                        Ya, Kirim Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function konfirmasiKirim() {
            var modal = document.getElementById('modalKirim');
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
        }

        function tutupModalKirim() {
            var modal = document.getElementById('modalKirim');
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
        }

        // Tutup modal saat klik di area luar kartu (backdrop)
        document.getElementById('modalKirim').addEventListener('click', function (e) {
            if (e.target === this) {
                tutupModalKirim();
            }
        });
    </script>
    @endpush
    @endsection