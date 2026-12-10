@extends('layouts.app')
@section('title', 'Detail Pendaftar')

@section('content')
    @php
        $pendaftaran->load('dokumens');
        $kelengkapan = \App\Models\DokumenPendaftaran::cekKelengkapan($pendaftaran);
        $pembayaran = $pendaftaran->pembayaran;
        $hasilSeleksi = $pendaftaran->hasilSeleksi;
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Data Pendaftar</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Pendaftar: {{ $pendaftaran->nama_siswa }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $pendaftaran->nomor_pendaftaran }} <span class="mx-1 text-slate-300">·</span> {{ $pendaftaran->jenjang }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.pendaftaran.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Kembali
            </a>
            <a href="{{ route('admin.pendaftaran.edit', $pendaftaran) }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                Edit Data
            </a>
            <a href="{{ route('admin.pendaftaran.cetak-pdf', $pendaftaran) }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Cetak PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Data Calon Siswa</h2>
                <p class="mt-1 text-xs text-slate-500">Identitas siswa dan informasi orang tua.</p>
            </div>
            <dl class="divide-y divide-slate-100 px-5">
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">No. Pendaftaran</dt>
                    <dd class="break-all font-mono font-medium text-slate-900">{{ $pendaftaran->nomor_pendaftaran }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Jenjang</dt>
                    <dd><span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ $pendaftaran->jenjang }}</span></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Siswa</dt>
                    <dd class="font-medium text-slate-900">{{ $pendaftaran->nama_siswa }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Tanggal Lahir</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->tanggal_lahir->format('d F Y') }} <span class="text-slate-500">({{ $pendaftaran->umurSiswa() }} tahun)</span></dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Tempat Lahir</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->tempat_lahir }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Asal Sekolah</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->asal_sekolah ?? '-' }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="whitespace-pre-line text-slate-800">{{ $pendaftaran->alamat }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Ayah</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->nama_ayah }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Nama Ibu</dt>
                    <dd class="text-slate-800">{{ $pendaftaran->nama_ibu }}</dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">No. HP Ortu</dt>
                    <dd>
                        <a href="https://wa.me/{{ $pendaftaran->no_hp_ortu }}?text={{ urlencode('Assalamu\'alaikum, kami dari panitia PPDB SD IT NURUL UMMAH TIGO JANGKO menghubungi terkait pendaftaran ananda ' . $pendaftaran->nama_siswa . '.') }}"
                            target="_blank" rel="noopener noreferrer" class="font-medium text-emerald-700 hover:text-emerald-800">
                            {{ $pendaftaran->no_hp_ortu }} <span class="text-xs">· Kirim WA</span>
                        </a>
                    </dd>
                </div>
                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-3 text-sm">
                    <dt class="text-slate-500">Status</dt>
                    @php
                        $statusKelas = match($pendaftaran->status) {
                            'submitted' => 'border-sky-200 bg-sky-50 text-sky-700',
                            'review' => 'border-amber-200 bg-amber-50 text-amber-700',
                            'lulus' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                            'tidak_lulus' => 'border-rose-200 bg-rose-50 text-rose-700',
                            default => 'border-slate-200 bg-slate-50 text-slate-600',
                        };
                    @endphp
                    <dd><span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium {{ $statusKelas }}">{{ $pendaftaran->labelStatus() }}</span></dd>
                </div>
            </dl>
        </section>

        <div class="space-y-5 xl:col-span-3">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Bukti Pembayaran</h2>
                        <p class="mt-1 text-xs text-slate-500">Informasi dan verifikasi transfer pendaftaran.</p>
                    </div>
                    @if($pembayaran)
                        @php
                            $paymentStatusClass = match($pembayaran->status_verifikasi) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                default => 'border-amber-200 bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium {{ $paymentStatusClass }}">
                            {{ ucfirst($pembayaran->status_verifikasi) }}
                        </span>
                    @endif
                </div>
                <div class="p-5">
                    @if($pembayaran)
                        <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div><dt class="text-xs text-slate-500">Jumlah</dt><dd class="mt-0.5 font-medium text-slate-900">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Tanggal</dt><dd class="mt-0.5 text-slate-800">{{ $pembayaran->tanggal_bayar?->format('d F Y') ?? '-' }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Transfer ke</dt><dd class="mt-0.5 text-slate-800">{{ $pembayaran->bank?->nama_bank ?? '-' }} ({{ $pembayaran->bank?->nomor_rekening ?? '-' }})</dd></div>
                            <div><dt class="text-xs text-slate-500">Bank Pengirim</dt><dd class="mt-0.5 text-slate-800">{{ $pembayaran->bank_pengirim }} — {{ $pembayaran->nama_pengirim }}</dd></div>
                        </dl>
                        <a href="{{ $pembayaran->urlBukti() }}" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                            Lihat Bukti
                        </a>

                        @if($pembayaran->status_verifikasi === 'menunggu')
                            <form action="{{ route('admin.verifikasi.pembayaran', $pembayaran) }}" method="POST" class="mt-4 space-y-3">
                                @csrf
                                <div>
                                    <label for="keterangan-pembayaran" class="mb-1.5 block text-xs font-medium text-slate-600">Keterangan <span class="font-normal">(opsional)</span></label>
                                    <input id="keterangan-pembayaran" type="text" name="keterangan" placeholder="Tambahkan keterangan jika diperlukan"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                </div>
                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <button type="submit" name="status_verifikasi" value="diterima"
                                        class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                                        Terima Pembayaran
                                    </button>
                                    <button type="submit" name="status_verifikasi" value="ditolak"
                                        class="inline-flex flex-1 items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                        Tolak Pembayaran
                                    </button>
                                </div>
                            </form>
                        @endif
                    @else
                        <p class="rounded-lg bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Belum ada bukti pembayaran.</p>
                    @endif
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Verifikasi Dokumen</h2>
                        <p class="mt-1 text-xs text-slate-500">Periksa dokumen wajib dan opsional yang diunggah.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium {{ $kelengkapan['lengkap'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                            {{ $kelengkapan['total_selesai'] }}/{{ $kelengkapan['total_wajib'] }} dokumen wajib
                        </span>
                        <a href="{{ route('dokumen.download-all', $pendaftaran) }}"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-medium text-white transition-colors hover:bg-emerald-700">
                            Download Semua Dokumen
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($kelengkapan['detail'] as $jenisKey => $item)
                        @php
                            $info = $item['info'];
                            $dokumen = $item['dokumen'];
                            $status = $item['status'];
                            $documentStatusClass = match($status) {
                                'diterima' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'ditolak' => 'border-rose-200 bg-rose-50 text-rose-700',
                                'menunggu' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-50 text-slate-600',
                            };
                        @endphp
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">
                                        {{ $info['label'] }}
                                        @if($info['opsional'])
                                            <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Opsional</span>
                                        @endif
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $info['info'] }}</p>
                                </div>
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium {{ $documentStatusClass }}">
                                    {{ $status === 'diterima' ? 'Diterima' : ($status === 'ditolak' ? 'Ditolak' : ($status === 'menunggu' ? 'Menunggu' : 'Belum Upload')) }}
                                </span>
                            </div>

                            @if($dokumen)
                                <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                    <p class="break-all text-sm font-medium text-slate-800">{{ $dokumen->nama_file_asli }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $dokumen->ukuranFormat() }} <span class="mx-1">·</span> {{ $dokumen->created_at->format('d M Y H:i') }}</p>
                                    <a href="{{ $dokumen->urlFile() }}" target="_blank" rel="noopener noreferrer"
                                        class="mt-3 inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">
                                        Preview Dokumen
                                    </a>
                                </div>

                                @if($status === 'menunggu')
                                    <form action="{{ route('admin.verifikasi.dokumen', $dokumen) }}" method="POST" class="mt-3 space-y-2">
                                        @csrf
                                        <label for="keterangan-{{ $dokumen->id }}" class="sr-only">Keterangan verifikasi dokumen {{ $info['label'] }}</label>
                                        <input id="keterangan-{{ $dokumen->id }}" type="text" name="keterangan" placeholder="Keterangan (opsional, diisi jika ditolak)"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                        <div class="flex flex-col gap-2 sm:flex-row">
                                            <button type="submit" name="status_verifikasi" value="diterima"
                                                class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                                                Terima Dokumen
                                            </button>
                                            <button type="submit" name="status_verifikasi" value="ditolak"
                                                class="inline-flex flex-1 items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                                Tolak Dokumen
                                            </button>
                                        </div>
                                    </form>
                                @elseif($status === 'ditolak' && $dokumen->keterangan)
                                    <p class="mt-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                                        <span class="font-semibold">Alasan:</span> {{ $dokumen->keterangan }}
                                    </p>
                                @elseif($status === 'diterima')
                                    <p class="mt-3 text-xs text-emerald-700">
                                        Diverifikasi oleh {{ $dokumen->verifikator?->name ?? '-' }}
                                        pada {{ $dokumen->verified_at?->format('d M Y H:i') ?? '-' }}
                                    </p>
                                @endif
                            @else
                                <p class="mt-3 text-sm italic text-slate-500">Belum ada file yang diunggah.</p>
                            @endif
                        </article>
                    @empty
                        <p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada dokumen untuk jenjang ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Hasil Seleksi & Penilaian</h2>
                    <p class="mt-1 text-xs text-slate-500">Nilai dan keputusan akan disimpan ke hasil seleksi pendaftar.</p>
                </div>
                <form action="{{ $hasilSeleksi ? route('admin.hasil_seleksi.update', $hasilSeleksi) : route('admin.hasil_seleksi.store', $pendaftaran) }}"
                    method="POST" class="space-y-4 p-5">
                    @csrf
                    @if($hasilSeleksi) @method('PUT') @endif

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nilai_kuis" class="mb-1.5 block text-sm font-medium text-slate-700">Nilai Tes</label>
                            <input id="nilai_kuis" type="number" name="nilai_kuis" min="0" max="100" step="0.5"
                                value="{{ old('nilai_kuis', $hasilSeleksi?->nilai_kuis) }}"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="nilai_wawancara" class="mb-1.5 block text-sm font-medium text-slate-700">Nilai Wawancara</label>
                            <input id="nilai_wawancara" type="number" name="nilai_wawancara" min="0" max="100" step="0.5"
                                value="{{ old('nilai_wawancara', $hasilSeleksi?->nilai_wawancara) }}"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                    </div>

                    @if($hasilSeleksi?->nilai_akhir)
                        <p class="rounded-lg border border-sky-200 bg-sky-50 px-3.5 py-2.5 text-sm text-sky-800">
                            Nilai akhir: <strong>{{ $hasilSeleksi->nilai_akhir }}</strong>
                        </p>
                    @endif

                    <div>
                        <label for="keputusan" class="mb-1.5 block text-sm font-medium text-slate-700">Keputusan Seleksi <span class="text-rose-600">*</span></label>
                        <select id="keputusan" name="keputusan" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">-- Pilih Keputusan --</option>
                            <option value="lulus" {{ old('keputusan', $hasilSeleksi?->keputusan) === 'lulus' ? 'selected' : '' }}>Lulus</option>
                            <option value="tidak_lulus" {{ old('keputusan', $hasilSeleksi?->keputusan) === 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                        </select>
                    </div>
                    <div>
                        <label for="catatan" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('catatan', $hasilSeleksi?->catatan) }}</textarea>
                    </div>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                        {{ $hasilSeleksi ? 'Perbarui Hasil Seleksi' : 'Simpan Hasil Seleksi & Kirim Notifikasi' }}
                    </button>
                </form>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Kirim Notifikasi ke User</h2>
                    <p class="mt-1 text-xs text-slate-500">Kirim pesan tambahan terkait pendaftaran ini.</p>
                </div>
                <a href="{{ route('admin.notifikasi.create', $pendaftaran) }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                    Kirim Notifikasi Manual
                </a>
            </section>
        </div>
    </div>
@endsection
