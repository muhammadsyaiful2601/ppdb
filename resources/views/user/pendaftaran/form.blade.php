@extends('layouts.app')
@section('title', $mode === 'edit' ? 'Edit Formulir' : 'Formulir Pendaftaran')

@section('content')
    @php
        $judulHalaman = $mode === 'edit' ? 'Edit Formulir & Berkas' : 'Formulir Pendaftaran Baru';

        $inputBase = 'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:ring-2';
        $field = fn (string $name) => $inputBase . ' ' . ($errors->has($name)
            ? 'border-rose-300 bg-rose-50/30 focus:border-rose-400 focus:ring-rose-500/20'
            : 'border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20');
    @endphp

    {{-- ══════════════════════════════
         PAGE HEADER
    ══════════════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="min-w-0">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-slate-900">{{ $judulHalaman }}</h1>
                @if ($pendaftaran)
                    <span class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-0.5 font-mono text-xs font-semibold text-slate-500">
                        #{{ $pendaftaran->nomor_pendaftaran }}
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Isi data siswa, orang tua, dan upload berkas dengan lengkap dan benar
            </p>
        </div>

        <a href="{{ route('user.pendaftaran.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 rounded-lg text-sm transition shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            Kembali
        </a>
    </div>

    <form action="{{ $mode === 'edit'
            ? route('user.pendaftaran.update', $pendaftaran)
            : route('user.pendaftaran.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="mainForm">
        @csrf
        @if ($mode === 'edit') @method('PUT') @endif

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

            {{-- Progress bar tipis --}}
            <div class="h-1 w-full bg-slate-100">
                <div class="h-full bg-emerald-500 transition-all duration-300" id="progressFill" style="width:33%"></div>
            </div>

            {{-- ══════════════════════════════
                 STEPPER NAVIGATION
            ══════════════════════════════ --}}
            <div class="border-b border-slate-200 bg-slate-50/70 px-4 sm:px-6 py-4">
                <div class="grid grid-cols-3 gap-2 sm:gap-4">
                    <button type="button" id="tabn-0" onclick="goTab(0)"
                            class="tab-nav-btn flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 rounded-xl px-1.5 sm:px-3 py-2 text-center sm:text-left transition hover:bg-white/70">
                        <span id="circle-0"
                              class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold shrink-0 transition bg-emerald-600 border-emerald-600 text-white ring-4 ring-emerald-100">
                            1
                        </span>
                        <span class="min-w-0">
                            <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Langkah 1</span>
                            <span id="label-0" class="block text-[11px] sm:text-sm font-semibold text-slate-900 leading-tight">Data Siswa</span>
                        </span>
                    </button>

                    <button type="button" id="tabn-1" onclick="goTab(1)"
                            class="tab-nav-btn flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 rounded-xl px-1.5 sm:px-3 py-2 text-center sm:text-left transition hover:bg-white/70">
                        <span id="circle-1"
                              class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold shrink-0 transition bg-white border-slate-200 text-slate-400">
                            2
                        </span>
                        <span class="min-w-0">
                            <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Langkah 2</span>
                            <span id="label-1" class="block text-[11px] sm:text-sm font-semibold text-slate-500 leading-tight">Data Orang Tua</span>
                        </span>
                    </button>

                    <button type="button" id="tabn-2" onclick="goTab(2)"
                            class="tab-nav-btn flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 rounded-xl px-1.5 sm:px-3 py-2 text-center sm:text-left transition hover:bg-white/70">
                        <span id="circle-2"
                              class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold shrink-0 transition bg-white border-slate-200 text-slate-400">
                            3
                        </span>
                        <span class="min-w-0">
                            <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Langkah 3</span>
                            <span id="label-2" class="block text-[11px] sm:text-sm font-semibold text-slate-500 leading-tight">Upload Berkas</span>
                        </span>
                    </button>
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 TAB 1: DATA SISWA
            ══════════════════════════════════════ --}}
            <div class="tab-pane p-5 sm:p-6" id="tab-0">

                {{-- Pilih Jenjang (hanya mode create) --}}
                @if ($mode === 'create')
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22 10v6"></path>
                            <path d="M2 10 12 5l10 5-10 5-10-5Z"></path>
                            <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"></path>
                        </svg>
                        <h2 class="text-sm font-semibold text-slate-900">Pilih Jenjang Pendidikan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        @foreach ($jenjangAktif as $j)
                            @php
                                $subJenjang = ['SDIT' => 'Usia 6–12 tahun'][$j] ?? 'Jenjang pendidikan';
                                $dipilih = old('jenjang') === $j;
                            @endphp
                            <div onclick="pilihJenjang('{{ $j }}', this)"
                                 class="jenjang-card-opt relative rounded-xl border-2 p-4 text-center cursor-pointer transition {{ $dipilih
                                     ? 'border-emerald-600 bg-emerald-50/40'
                                     : 'border-slate-200 bg-white hover:border-emerald-300 hover:bg-emerald-50/30' }}">
                                <span data-check
                                      class="absolute top-2 right-2 w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center {{ $dipilih ? '' : 'hidden' }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m5 12 5 5L20 7"></path>
                                    </svg>
                                </span>

                                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M22 10v6"></path>
                                        <path d="M2 10 12 5l10 5-10 5-10-5Z"></path>
                                        <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"></path>
                                    </svg>
                                </div>

                                <div class="text-sm font-bold text-slate-900">{{ $j }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $subJenjang }}</div>

                                <input type="radio" name="jenjang" value="{{ $j }}"
                                       class="sr-only jenjang-radio" {{ $dipilih ? 'checked' : '' }}>
                            </div>
                        @endforeach
                    </div>

                    @error('jenjang')
                        <p class="mb-6 flex items-center gap-1.5 text-sm text-rose-600">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v5"></path>
                                <path d="M12 16h.01"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                @endif

                <div class="flex items-center gap-2 mb-4 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <h2 class="text-sm font-semibold text-slate-900">Data Calon Siswa</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_siswa" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Lengkap Siswa <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_siswa" id="nama_siswa"
                               class="{{ $field('nama_siswa') }}"
                               value="{{ old('nama_siswa', $pendaftaran?->nama_siswa) }}"
                               placeholder="Sesuai akta kelahiran" required>
                        @error('nama_siswa')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="{{ $field('jenis_kelamin') }}" required>
                            <option value="">Pilih...</option>
                            <option value="L" {{ old('jenis_kelamin', $pendaftaran?->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $pendaftaran?->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tempat Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir"
                               class="{{ $field('tempat_lahir') }}"
                               value="{{ old('tempat_lahir', $pendaftaran?->tempat_lahir) }}"
                               placeholder="Kota/kabupaten kelahiran" required>
                        @error('tempat_lahir')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                               class="{{ $field('tanggal_lahir') }}"
                               value="{{ old('tanggal_lahir', $pendaftaran?->tanggal_lahir?->format('Y-m-d')) }}" required>
                        @error('tanggal_lahir')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="agama" class="block text-sm font-medium text-slate-700 mb-1.5">Agama</label>
                        <input type="text" name="agama" id="agama"
                               class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-600 outline-none transition"
                               value="{{ old('agama', $pendaftaran?->agama ?? 'Islam') }}" readonly>
                    </div>

                    <div>
                        <label for="asal_sekolah" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Asal Sekolah <span class="text-xs font-normal text-slate-400">(opsional)</span>
                        </label>
                        <input type="text" name="asal_sekolah" id="asal_sekolah"
                               class="{{ $field('asal_sekolah') }}"
                               value="{{ old('asal_sekolah', $pendaftaran?->asal_sekolah) }}"
                               placeholder="Kosongkan jika belum sekolah">
                        @error('asal_sekolah')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Alamat Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="alamat" id="alamat" rows="3"
                                  class="{{ $field('alamat') }} resize-y"
                                  placeholder="Jalan, RT/RW, desa/kelurahan, kecamatan, kabupaten/kota"
                                  required>{{ old('alamat', $pendaftaran?->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 TAB 2: DATA ORANG TUA
            ══════════════════════════════════════ --}}
            <div class="tab-pane p-5 sm:p-6 hidden" id="tab-1">
                <div class="flex items-center gap-2 mb-4 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <h2 class="text-sm font-semibold text-slate-900">Data Orang Tua / Wali</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_ayah" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Ayah <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_ayah" id="nama_ayah"
                               class="{{ $field('nama_ayah') }}"
                               value="{{ old('nama_ayah', $pendaftaran?->nama_ayah) }}"
                               placeholder="Nama lengkap ayah" required>
                        @error('nama_ayah')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_ibu" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Ibu <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_ibu" id="nama_ibu"
                               class="{{ $field('nama_ibu') }}"
                               value="{{ old('nama_ibu', $pendaftaran?->nama_ibu) }}"
                               placeholder="Nama lengkap ibu" required>
                        @error('nama_ibu')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp_ortu" class="block text-sm font-medium text-slate-700 mb-1.5">
                            No. HP / WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-500">+62</span>
                            <input type="text" name="no_hp_ortu" id="no_hp_ortu"
                                   class="{{ str_replace('px-3.5', 'pl-12 pr-3.5', $field('no_hp_ortu')) }}"
                                   value="{{ old('no_hp_ortu', $pendaftaran?->no_hp_ortu) }}"
                                   placeholder="81234567890" required>
                        </div>
                        @error('no_hp_ortu')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pekerjaan_ayah" class="block text-sm font-medium text-slate-700 mb-1.5">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah"
                               class="{{ $field('pekerjaan_ayah') }}"
                               value="{{ old('pekerjaan_ayah', $pendaftaran?->pekerjaan_ayah) }}"
                               placeholder="Wiraswasta, PNS, dll.">
                        @error('pekerjaan_ayah')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pekerjaan_ibu" class="block text-sm font-medium text-slate-700 mb-1.5">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu"
                               class="{{ $field('pekerjaan_ibu') }}"
                               value="{{ old('pekerjaan_ibu', $pendaftaran?->pekerjaan_ibu) }}"
                               placeholder="IRT, Guru, dll.">
                        @error('pekerjaan_ibu')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat_ortu" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Alamat Orang Tua
                            <span class="text-xs font-normal text-slate-400">(opsional, jika berbeda dengan alamat siswa)</span>
                        </label>
                        <textarea name="alamat_ortu" id="alamat_ortu" rows="3"
                                  class="{{ $field('alamat_ortu') }} resize-y"
                                  placeholder="Kosongkan jika sama dengan alamat siswa">{{ old('alamat_ortu', $pendaftaran?->alamat_ortu) }}</textarea>
                        @error('alamat_ortu')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 TAB 3: UPLOAD BERKAS
            ══════════════════════════════════════ --}}
            <div class="tab-pane p-5 sm:p-6 hidden" id="tab-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 mb-4 pb-2 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"></path>
                        </svg>
                        <h2 class="text-sm font-semibold text-slate-900">Upload Berkas Persyaratan</h2>
                    </div>
                    <span class="text-xs text-slate-500">JPG / PNG / PDF · maks. 2 MB per file</span>
                </div>

                {{-- Progress kelengkapan (mode edit saja) --}}
                @if ($mode === 'edit')
                    @php
                        $jenisList     = $jenisDokumen;
                        $totalWajib    = collect($jenisList)->where('opsional', false)->count();
                        $sudahUpload   = $dokumenList->count();
                        $sudahDiterima = $dokumenList->where('status_verifikasi', 'diterima')->count();
                        $persen        = $totalWajib > 0 ? min(100, round($sudahUpload / $totalWajib * 100)) : 0;
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 mb-5 flex items-center gap-4">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800">
                                Kelengkapan Berkas — {{ $pendaftaran->jenjang }}
                            </p>
                            <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden mt-2">
                                <div class="h-full rounded-full transition-all duration-300 {{ $persen >= 100 ? 'bg-emerald-500' : 'bg-emerald-600' }}"
                                     style="width: {{ $persen }}%"></div>
                            </div>
                            <p class="text-xs text-slate-500 mt-1.5">
                                {{ $sudahUpload }}/{{ $totalWajib }} berkas wajib diunggah
                                @if ($sudahDiterima > 0) · {{ $sudahDiterima }} diterima admin @endif
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-2xl font-bold {{ $persen >= 100 ? 'text-emerald-600' : ($persen > 0 ? 'text-amber-600' : 'text-slate-400') }}">
                                {{ $persen }}%
                            </div>
                            <div class="text-[11px] text-slate-500">lengkap</div>
                        </div>
                    </div>
                @endif

                {{-- Pesan mode create --}}
                @if ($mode === 'create')
                    <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 mb-5 flex gap-3">
                        <svg class="w-5 h-5 text-sky-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                        <p class="text-sm text-sky-800">
                            Upload berkas sekarang <span class="font-semibold">opsional</span> — Anda bisa melengkapinya
                            nanti lewat menu <span class="font-semibold">Edit Formulir &amp; Berkas</span>.
                            Namun formulir tidak bisa dikirim sebelum berkas wajib lengkap.
                        </p>
                    </div>

                    {{-- Hint jika jenjang belum dipilih --}}
                    <div id="hintPilihJenjang" class="text-center py-10 rounded-xl border border-slate-200 bg-slate-50/50">
                        <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 19V5"></path>
                                <path d="m5 12 7-7 7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-slate-500">
                            Kembali ke langkah <span class="font-semibold text-slate-700">Data Siswa</span>
                            dan pilih jenjang terlebih dahulu
                        </p>
                    </div>
                @endif

                {{-- Grid upload dokumen --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="uploadGrid"
                     style="{{ $mode === 'create' ? 'display:none' : '' }}">

                    @php
                        // Mode edit: gunakan $jenisDokumen dari controller
                        // Mode create: render semua, filter via JS berdasarkan jenjang
                        $semuaDokumen = $mode === 'edit'
                            ? $jenisDokumen
                            : \App\Models\DokumenPendaftaran::daftarJenis();
                    @endphp

                    @foreach ($semuaDokumen as $jenisKey => $info)
                        @php
                            $dokAda        = $dokumenList[$jenisKey] ?? null;
                            $statusVerif   = $dokAda?->status_verifikasi ?? null;
                            $sudahDiterima = $statusVerif === 'diterima';
                        @endphp

                        <div class="dokumen-upload-item rounded-xl border border-slate-200 bg-white p-4"
                             data-jenjang="{{ implode(',', $info['jenjang']) }}"
                             {{ $mode === 'create' ? 'style=display:none' : '' }}>

                            {{-- Label + badge --}}
                            <div class="flex items-start justify-between gap-3 mb-1">
                                <div class="flex items-start gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <path d="M14 2v6h6"></path>
                                    </svg>
                                    <span class="text-sm font-semibold text-slate-800">{{ $info['label'] }}</span>
                                </div>
                                @if ($info['opsional'])
                                    <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500 shrink-0">
                                        Opsional
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 shrink-0">
                                        Wajib
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mb-3">{{ $info['info'] }}</p>

                            {{-- Status dokumen yang sudah ada --}}
                            @if ($dokAda && $statusVerif)
                                <div class="mb-3 rounded-lg border px-3 py-2 flex items-center gap-2
                                            {{ $sudahDiterima
                                                ? 'border-emerald-200 bg-emerald-50'
                                                : ($statusVerif === 'ditolak' ? 'border-rose-200 bg-rose-50' : 'border-amber-200 bg-amber-50') }}">
                                    <svg class="w-4 h-4 shrink-0 {{ $sudahDiterima ? 'text-emerald-600' : ($statusVerif === 'ditolak' ? 'text-rose-600' : 'text-amber-600') }}"
                                         fill="none" stroke="currentColor" stroke-width="1.75"
                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                        @if ($sudahDiterima)
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                                        @elseif ($statusVerif === 'ditolak')
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="m15 9-6 6"></path>
                                            <path d="m9 9 6 6"></path>
                                        @else
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 7v5l3 2"></path>
                                        @endif
                                    </svg>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-semibold
                                                  {{ $sudahDiterima ? 'text-emerald-800' : ($statusVerif === 'ditolak' ? 'text-rose-800' : 'text-amber-800') }}">
                                            {{ $dokAda->nama_file_asli }}
                                        </p>
                                        <p class="text-[11px]
                                                  {{ $sudahDiterima ? 'text-emerald-600' : ($statusVerif === 'ditolak' ? 'text-rose-600' : 'text-amber-700') }}">
                                            {{ $dokAda->ukuranFormat() }} ·
                                            @if ($sudahDiterima)
                                                Diterima admin
                                            @elseif ($statusVerif === 'ditolak')
                                                Ditolak: {{ $dokAda->keterangan ?? '-' }}
                                            @else
                                                Menunggu verifikasi admin
                                            @endif
                                        </p>
                                    </div>
                                    @if (!$sudahDiterima)
                                        <a href="{{ $dokAda->urlFile() }}" target="_blank" rel="noopener"
                                           class="shrink-0 rounded-md p-1 hover:bg-white/60 transition"
                                           title="Lihat file">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            @endif

                            {{-- Upload box --}}
                            @if ($sudahDiterima)
                                {{-- Sudah diterima admin: terkunci --}}
                                <div class="rounded-xl border-2 border-emerald-200 bg-emerald-50/60 p-5 text-center">
                                    <div class="w-10 h-10 rounded-lg bg-white border border-emerald-200 flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                            <path d="m9 12 2 2 4-4"></path>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-semibold text-emerald-700">Sudah Diverifikasi</p>
                                    <p class="text-[11px] text-emerald-600 mt-0.5">Tidak dapat diganti</p>
                                </div>
                            @else
                                {{-- Bisa upload --}}
                                <div class="relative overflow-hidden rounded-xl border-2 border-dashed border-slate-300 hover:border-emerald-500 bg-slate-50/50 p-5 transition {{ $dokAda ? 'border-emerald-500 bg-emerald-50/50' : '' }}"
                                     id="box-{{ $jenisKey }}"
                                     ondragover="event.preventDefault();this.classList.add('border-emerald-500','bg-emerald-50/50')"
                                     ondragleave="this.classList.remove('border-emerald-500','bg-emerald-50/50')"
                                     ondrop="handleDrop(event,'{{ $jenisKey }}')">

                                    <input type="file"
                                           name="dokumen[{{ $jenisKey }}]"
                                           id="file-{{ $jenisKey }}"
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           class="absolute inset-0 z-0 w-full h-full opacity-0 cursor-pointer"
                                           onchange="previewFile(this,'{{ $jenisKey }}')">

                                    <div class="relative z-10 pointer-events-none text-center">
                                        {{-- Placeholder --}}
                                        <div id="placeholder-{{ $jenisKey }}" style="{{ $dokAda ? 'display:none' : '' }}">
                                            <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center mx-auto mb-2">
                                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <path d="m17 8-5-5-5 5"></path>
                                                    <path d="M12 3v12"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs font-semibold text-slate-700">Klik atau seret file ke sini</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">JPG · PNG · PDF · Maks 2MB</p>
                                        </div>

                                        {{-- Preview file baru --}}
                                        <div id="preview-{{ $jenisKey }}" style="{{ $dokAda ? '' : 'display:none' }}">
                                            <div class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-left">
                                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <path d="M14 2v6h6"></path>
                                                    <path d="m9 15 2 2 4-4"></path>
                                                </svg>
                                                <span class="min-w-0 flex-1">
                                                    <span id="fname-{{ $jenisKey }}" class="block truncate text-xs font-semibold text-emerald-800">
                                                        {{ $dokAda?->nama_file_asli ?? '' }}
                                                    </span>
                                                    <span id="fsize-{{ $jenisKey }}" class="block text-[11px] text-emerald-600">
                                                        {{ $dokAda?->ukuranFormat() ?? '' }}
                                                    </span>
                                                </span>
                                                <button type="button"
                                                        onclick="hapusFile('{{ $jenisKey }}')"
                                                        class="pointer-events-auto shrink-0 rounded-md p-1 text-rose-500 hover:bg-white/70 hover:text-rose-600 transition"
                                                        aria-label="Hapus file">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                                        <circle cx="12" cy="12" r="9"></circle>
                                                        <path d="m15 9-6 6"></path>
                                                        <path d="m9 9 6 6"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            @if ($dokAda)
                                                <p class="text-[11px] text-slate-400 mt-1.5">Klik untuk ganti file</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                </div>{{-- /upload-grid --}}
            </div>

            {{-- ── Wizard Footer ── --}}
            <div class="px-5 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div id="stepInfo" class="text-xs font-medium text-slate-500">Langkah 1 dari 3</div>

                <div class="flex items-center gap-2">
                    <button type="button" id="btnPrev" onclick="prevTab()" style="display:none"
                            class="inline-flex items-center gap-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m12 19-7-7 7-7"></path>
                            <path d="M19 12H5"></path>
                        </svg>
                        Sebelumnya
                    </button>

                    <button type="button" id="btnNext" onclick="nextTab()"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-xs transition">
                        Selanjutnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </button>

                    @if ($mode === 'edit')
                        <a href="{{ route('user.pendaftaran.preview', $pendaftaran) }}"
                           id="btnPreviewSubmit"
                           style="display:none"
                           class="inline-flex items-center gap-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            Preview &amp; Kirim
                        </a>
                    @endif

                    <button type="submit" id="btnSimpan" style="display:none"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                            <path d="M17 21v-8H7v8"></path>
                            <path d="M7 3v5h8"></path>
                        </svg>
                        {{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Formulir' }}
                    </button>
                </div>
            </div>

        </div>
    </form>
@endsection

@push('scripts')
    <script>
        // ══════════════════════════════════════════════
        // STATE
        // ══════════════════════════════════════════════
        let currentTab = 0;
        const totalTabs = 3;
        // Jenjang yang dipilih (mode create)
        let selectedJenjang = @json(old('jenjang', $pendaftaran?->jenjang ?? ''));

        const circleBase = 'w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold shrink-0 transition';
        const circleStyles = {
            pending: 'bg-white border-slate-200 text-slate-400',
            active: 'bg-emerald-600 border-emerald-600 text-white ring-4 ring-emerald-100',
            done: 'bg-emerald-50 border-emerald-200 text-emerald-600',
        };
        const checkIcon = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7"></path></svg>';

        function paintStep(i, state) {
            const circle = document.getElementById('circle-' + i);
            if (!circle) return;
            circle.className = circleBase + ' ' + circleStyles[state];
            circle.innerHTML = state === 'done' ? checkIcon : String(i + 1);

            const label = document.getElementById('label-' + i);
            if (label) {
                label.classList.toggle('text-slate-900', state !== 'pending');
                label.classList.toggle('text-slate-500', state === 'pending');
            }
        }

        // ══════════════════════════════════════════════
        // TAB NAVIGATION
        // ══════════════════════════════════════════════
        function goTab(idx) {
            // Validasi tab 1 sebelum pindah ke tab 2 atau 3
            if (idx > 0 && !validateTab0()) return;
            if (idx > 1 && !validateTab1()) return;

            // Sembunyikan semua tab
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.tab-nav-btn').forEach(b => b.classList.remove('active', 'done'));

            // Tampilkan tab yang dipilih
            document.getElementById('tab-' + idx).classList.remove('hidden');
            document.getElementById('tabn-' + idx).classList.add('active');

            // Update circle status
            for (let i = 0; i < totalTabs; i++) {
                if (i < idx) {
                    paintStep(i, 'done');
                    document.getElementById('tabn-' + i).classList.add('done');
                } else if (i === idx) {
                    paintStep(i, 'active');
                } else {
                    paintStep(i, 'pending');
                }
            }

            // Progress bar
            const persen = ((idx + 1) / totalTabs * 100).toFixed(0);
            document.getElementById('progressFill').style.width = persen + '%';

            // Footer tombol
            document.getElementById('stepInfo').textContent = 'Langkah ' + (idx + 1) + ' dari ' + totalTabs;
            document.getElementById('btnPrev').style.display = idx === 0 ? 'none' : '';
            document.getElementById('btnNext').style.display = idx === totalTabs - 1 ? 'none' : '';
            document.getElementById('btnSimpan').style.display = idx === totalTabs - 1 && '{{ $mode }}' !== 'edit' ? '' : 'none';
            @if ($mode === 'edit')
            const btnPreview = document.getElementById('btnPreviewSubmit');
            if (btnPreview) {
                btnPreview.style.display = idx === totalTabs - 1 ? '' : 'none';
            }
            @endif

            currentTab = idx;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function nextTab() { goTab(currentTab + 1); }
        function prevTab() { goTab(currentTab - 1); }

        // ══════════════════════════════════════════════
        // VALIDASI PER TAB
        // ══════════════════════════════════════════════
        function markInvalid(el) {
            el.classList.remove('border-slate-300');
            el.classList.add('border-rose-400', 'ring-2', 'ring-rose-100');
        }

        function clearInvalid(el) {
            el.classList.add('border-slate-300');
            el.classList.remove('border-rose-400', 'ring-2', 'ring-rose-100');
        }

        function checkRequired(names, pesan) {
            let valid = true;
            names.forEach(name => {
                const el = document.querySelector('[name="' + name + '"]');
                if (!el) return;

                if (!el.value.trim()) {
                    markInvalid(el);
                    valid = false;
                } else {
                    clearInvalid(el);
                }
            });

            if (!valid) {
                alert(pesan);
                return false;
            }
            return true;
        }

        function validateTab0() {
            // Cek jenjang dipilih (mode create)
            @if ($mode === 'create')
            if (!selectedJenjang) {
                alert('Pilih jenjang pendidikan terlebih dahulu.');
                return false;
            }
            @endif

            return checkRequired(
                ['nama_siswa', 'tanggal_lahir', 'jenis_kelamin', 'tempat_lahir', 'alamat'],
                'Lengkapi semua field bertanda * di langkah Data Siswa.'
            );
        }

        function validateTab1() {
            return checkRequired(
                ['nama_ayah', 'nama_ibu', 'no_hp_ortu'],
                'Lengkapi semua field bertanda * di langkah Data Orang Tua.'
            );
        }

        // ══════════════════════════════════════════════
        // PILIH JENJANG (mode create)
        // ══════════════════════════════════════════════
        const cardBase = 'jenjang-card-opt relative rounded-xl border-2 p-4 text-center cursor-pointer transition';
        const cardIdle = 'border-slate-200 bg-white hover:border-emerald-300 hover:bg-emerald-50/30';
        const cardSelected = 'border-emerald-600 bg-emerald-50/40';

        function paintJenjangCard(card, selected) {
            card.className = cardBase + ' ' + (selected ? cardSelected : cardIdle);
            const check = card.querySelector('[data-check]');
            if (check) check.classList.toggle('hidden', !selected);
        }

        function pilihJenjang(jenjang, el) {
            // Update state
            selectedJenjang = jenjang;

            // Update visual kartu
            document.querySelectorAll('.jenjang-card-opt').forEach(c => paintJenjangCard(c, c === el));

            // Set nilai radio
            document.querySelectorAll('.jenjang-radio').forEach(r => r.checked = r.value === jenjang);

            // Tampilkan dokumen sesuai jenjang
            filterDokumenByJenjang(jenjang);
        }

        function filterDokumenByJenjang(jenjang) {
            const hint = document.getElementById('hintPilihJenjang');
            const grid = document.getElementById('uploadGrid');

            if (!jenjang) {
                if (hint) hint.style.display = '';
                if (grid) grid.style.display = 'none';
                return;
            }

            if (hint) hint.style.display = 'none';
            if (grid) grid.style.display = '';

            document.querySelectorAll('.dokumen-upload-item').forEach(item => {
                const jenjangList = item.dataset.jenjang.split(',');
                item.style.display = jenjangList.includes(jenjang) ? '' : 'none';
            });
        }

        // ══════════════════════════════════════════════
        // UPLOAD FILE
        // ══════════════════════════════════════════════
        function previewFile(input, key) {
            const file = input.files[0];
            if (!file) return;

            // Validasi ukuran 2MB
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB.\nUkuran file Anda: ' + formatBytes(file.size));
                input.value = '';
                return;
            }

            // Sembunyikan placeholder, tampilkan preview
            document.getElementById('placeholder-' + key).style.display = 'none';
            document.getElementById('preview-' + key).style.display = '';
            document.getElementById('fname-' + key).textContent = file.name;
            document.getElementById('fsize-' + key).textContent = formatBytes(file.size);

            // Ubah tampilan box
            const box = document.getElementById('box-' + key);
            box.classList.add('border-emerald-500', 'bg-emerald-50/50');
        }

        function hapusFile(key) {
            const input = document.getElementById('file-' + key);
            if (input) input.value = '';

            document.getElementById('placeholder-' + key).style.display = '';
            document.getElementById('preview-' + key).style.display = 'none';

            const box = document.getElementById('box-' + key);
            if (box) box.classList.remove('border-emerald-500', 'bg-emerald-50/50');
        }

        function handleDrop(event, key) {
            event.preventDefault();
            const box = event.currentTarget;
            box.classList.remove('border-emerald-500', 'bg-emerald-50/50');

            const file = event.dataTransfer.files[0];
            const input = document.getElementById('file-' + key);
            if (!file || !input) return;

            // Inject file ke input
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            previewFile(input, key);
        }

        function formatBytes(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
            return Math.round(bytes / 1024) + ' KB';
        }

        // ══════════════════════════════════════════════
        // SUBMIT: Loading spinner
        // ══════════════════════════════════════════════
        document.getElementById('mainForm').addEventListener('submit', function (e) {
            // Validasi tab 1 & 2 sebelum submit
            if (!validateTab0() || !validateTab1()) {
                e.preventDefault();
                return;
            }

            const btn = document.getElementById('btnSimpan');
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity="0.25"></circle><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path></svg> Menyimpan...';
        });

        // ══════════════════════════════════════════════
        // INIT
        // ══════════════════════════════════════════════
        document.addEventListener('DOMContentLoaded', function () {
            // Mode create: filter berkas jika jenjang sudah dipilih (dari old())
            @if ($mode === 'create')
            if (selectedJenjang) {
                filterDokumenByJenjang(selectedJenjang);
                // Highlight kartu jenjang
                document.querySelectorAll('.jenjang-card-opt').forEach(c => {
                    const radio = c.querySelector('.jenjang-radio');
                    paintJenjangCard(c, !!radio && radio.value === selectedJenjang);
                });
            }
            @endif

            // Jika ada error validasi dari server, buka tab yang error
            @if ($errors->has('jenjang') || $errors->has('nama_siswa') || $errors->has('tanggal_lahir') || $errors->has('jenis_kelamin') || $errors->has('tempat_lahir') || $errors->has('alamat'))
                goTab(0);
            @elseif ($errors->has('nama_ayah') || $errors->has('nama_ibu') || $errors->has('no_hp_ortu'))
                goTab(1);
            @endif
        });
    </script>
@endpush
