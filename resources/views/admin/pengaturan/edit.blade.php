@extends('layouts.app')
@section('title', 'Edit Pengaturan PPDB')

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Pengaturan PPDB</h1>
        <p class="text-sm text-slate-500 mt-1">
            {{ $pengaturan->jenjang }} — Tahun Ajaran {{ $pengaturan->tahun_ajaran }}
        </p>
    </div>

    <a href="{{ route('admin.pengaturan.index') }}"
       class="inline-flex items-center justify-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali
    </a>
</div>

<form action="{{ route('admin.pengaturan.update', $pengaturan) }}" method="POST" class="max-w-4xl">
    @csrf
    @method('PUT')

    <input type="hidden" name="jenjang" value="{{ $pengaturan->jenjang }}">
    <input type="hidden" name="tahun_ajaran" value="{{ $pengaturan->tahun_ajaran }}">

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

        {{-- Header kartu --}}
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M3 21h18"></path>
                        <path d="M4 10h16"></path>
                        <path d="M5 21V10l7-6 7 6v11"></path>
                        <path d="M9 21v-6h6v6"></path>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900">{{ $pengaturan->jenjang }} {{ $pengaturan->tahun_ajaran }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui konfigurasi pendaftaran dan biaya</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold shrink-0 self-start sm:self-auto
                         {{ $pengaturan->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                <span class="w-2 h-2 rounded-full {{ $pengaturan->is_aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                {{ $pengaturan->is_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        {{-- Body form --}}
        <div class="p-6 space-y-5">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Tanggal buka --}}
                <div>
                    <label for="tanggal_buka" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Buka Pendaftaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_buka" name="tanggal_buka" required
                           value="{{ old('tanggal_buka', $pengaturan->tanggal_buka?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 @error('tanggal_buka') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('tanggal_buka')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal tutup --}}
                <div>
                    <label for="tanggal_tutup" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Tutup Pendaftaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_tutup" name="tanggal_tutup" required
                           value="{{ old('tanggal_tutup', $pengaturan->tanggal_tutup?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 @error('tanggal_tutup') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('tanggal_tutup')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Biaya --}}
                <div>
                    <label for="biaya_pendaftaran" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Biaya Pendaftaran (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="biaya_pendaftaran" name="biaya_pendaftaran" min="0" required
                           value="{{ old('biaya_pendaftaran', $pengaturan->biaya_pendaftaran) }}"
                           class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white outline-none transition focus:ring-2 @error('biaya_pendaftaran') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('biaya_pendaftaran')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status PPDB --}}
                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-1.5">Status PPDB</span>

                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $pengaturan->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                            {{ $pengaturan->is_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <p class="mt-2 text-xs text-slate-500">Status hanya dapat diubah oleh Kepala Sekolah melalui dashboard.</p>
                    </div>
                </div>

            </div>

            {{-- Link grup WA jenjang --}}
            <div>
                <label for="link_grup_wa" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Link Grup WA Jenjang <span class="text-emerald-600 font-semibold">(Khusus Lulus)</span>
                </label>
                <input type="url" id="link_grup_wa" name="link_grup_wa"
                       value="{{ old('link_grup_wa', $pengaturan->link_grup_wa) }}"
                       placeholder="https://chat.whatsapp.com/..."
                       class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 outline-none transition focus:ring-2 @error('link_grup_wa') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                @error('link_grup_wa')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror

                <p class="text-xs text-slate-500 mt-1.5 flex items-start gap-1.5">
                    <svg class="w-4 h-4 shrink-0 mt-px" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>
                        Link ini otomatis muncul di <strong class="font-semibold text-slate-700">Langkah 6</strong> — hanya untuk peserta yang dinyatakan <strong class="font-semibold text-slate-700">lulus</strong>.
                        Berbeda dengan Link WA Umum (Langkah 4) yang berlaku umum.
                    </span>
                </p>
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan Tambahan</label>
                <textarea id="keterangan" name="keterangan" rows="3"
                          placeholder="Opsional: info tambahan tentang PPDB jenjang ini"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('keterangan', $pengaturan->keterangan) }}</textarea>
            </div>

        </div>

        {{-- Footer kartu --}}
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-slate-500">
                Perubahan akan langsung diterapkan pada jenjang {{ $pengaturan->jenjang }}.
            </p>

            <div class="flex items-center justify-end gap-2 shrink-0">
                <a href="{{ route('admin.pengaturan.index') }}"
                   class="inline-flex items-center justify-center gap-2 border border-slate-300 text-slate-700 hover:bg-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </div>

    </div>
</form>

@endsection
