@extends('layouts.app')
@section('title', 'Upload Dokumen')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Upload Dokumen Pendaftaran</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $pendaftaran->jenjang }} — {{ $pendaftaran->nama_siswa }}
                <span class="ml-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">#{{ $pendaftaran->nomor_pendaftaran }}</span>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('dokumen.download-all', $pendaftaran) }}"
                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Download Semua Dokumen
            </a>
            <a href="{{ route('user.pendaftaran.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    @php
        $totalWajib = $kelengkapan['total_wajib'];
        $totalSelesai = $kelengkapan['total_selesai'];
        $persen = $totalWajib > 0 ? round(($totalSelesai / $totalWajib) * 100) : 0;
    @endphp

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-semibold text-slate-800">Kelengkapan Dokumen Wajib</h2>
            <span class="text-sm font-semibold {{ $kelengkapan['lengkap'] ? 'text-emerald-700' : 'text-amber-700' }}">
                {{ $totalSelesai }} / {{ $totalWajib }} dokumen diterima
            </span>
        </div>
        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="progressbar"
            aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"
            aria-label="Kelengkapan dokumen {{ $persen }} persen">
            <div class="h-full rounded-full transition-all {{ $kelengkapan['lengkap'] ? 'bg-emerald-600' : 'bg-amber-500' }}"
                style="width: {{ $persen }}%"></div>
        </div>
        @if($kelengkapan['lengkap'])
            <div class="mt-4 flex items-start gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
                <p><strong>Semua dokumen wajib sudah diterima!</strong> Proses verifikasi berkas Anda sudah lengkap.</p>
            </div>
        @else
            <p class="mt-3 flex items-start gap-2 text-sm text-slate-500">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
                </svg>
                Upload semua dokumen wajib untuk melengkapi proses pendaftaran. Dokumen yang ditolak harap diupload ulang.
            </p>
        @endif
    </section>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        @foreach($kelengkapan['detail'] as $jenisKey => $item)
            @php
                $info = $item['info'];
                $dokumen = $item['dokumen'];
                $status = $item['status'];
                $statusConfig = match($status) {
                    'diterima' => ['label' => 'Diterima', 'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-700', 'icon' => 'check'],
                    'ditolak' => ['label' => 'Ditolak — Upload Ulang', 'classes' => 'border-rose-200 bg-rose-50 text-rose-700', 'icon' => 'cross'],
                    'menunggu' => ['label' => 'Menunggu Verifikasi', 'classes' => 'border-amber-200 bg-amber-50 text-amber-700', 'icon' => 'clock'],
                    default => ['label' => 'Belum Diupload', 'classes' => 'border-slate-200 bg-slate-50 text-slate-600', 'icon' => 'upload'],
                };
                $borderColor = match($status) {
                    'diterima' => 'border-l-emerald-500',
                    'ditolak' => 'border-l-rose-500',
                    'menunggu' => 'border-l-amber-500',
                    default => 'border-l-slate-300',
                };
            @endphp

            <section class="rounded-xl border border-slate-200 border-l-4 {{ $borderColor }} bg-white p-5 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $statusConfig['classes'] }}">
                            @if($statusConfig['icon'] === 'check')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                            @elseif($statusConfig['icon'] === 'cross')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" /></svg>
                            @elseif($statusConfig['icon'] === 'clock')
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" /></svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" /></svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-semibold text-slate-900">
                                {{ $info['label'] }}
                                @if($info['opsional'])
                                    <span class="ml-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Opsional</span>
                                @else
                                    <span class="ml-1 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">Wajib</span>
                                @endif
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $info['info'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium {{ $statusConfig['classes'] }}">
                        {{ $statusConfig['label'] }}
                    </span>
                </div>

                @if($dokumen)
                    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <p class="break-all text-sm font-medium text-slate-800">{{ $dokumen->nama_file_asli }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $dokumen->ukuranFormat() }} · Diupload {{ $dokumen->created_at->format('d M Y, H:i') }}
                        </p>
                        @if($status === 'ditolak' && $dokumen->keterangan)
                            <p class="mt-3 rounded-md border border-rose-200 bg-rose-50 p-2 text-xs text-rose-700">
                                <strong>Alasan ditolak:</strong> {{ $dokumen->keterangan }}
                            </p>
                        @endif
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ $dokumen->urlFile() }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100">
                                Preview Dokumen
                            </a>
                            @if($status !== 'diterima')
                                <form action="{{ route('user.dokumen.destroy', [$pendaftaran, $dokumen]) }}" method="POST"
                                    onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-3 py-1.5 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif

                @if($status !== 'diterima')
                    <form action="{{ route('user.dokumen.upload', $pendaftaran) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <input type="hidden" name="jenis_dokumen" value="{{ $jenisKey }}">
                        <label class="mb-1.5 block text-xs font-medium text-slate-700">
                            {{ $status === 'ditolak' ? 'Upload Ulang Dokumen' : 'Pilih File' }}
                            <span class="font-normal text-slate-500">(JPG/PNG/PDF, maks 2MB)</span>
                        </label>
                        <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required
                            class="block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200 @error('file') border-rose-400 @enderror">
                        @error('file') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        <button type="submit"
                            class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                            {{ $status === 'ditolak' ? 'Upload Ulang' : 'Upload Dokumen' }}
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-center text-sm font-medium text-emerald-700">Dokumen telah diverifikasi dan diterima.</p>
                @endif
            </section>
        @endforeach
    </div>

    <div class="mt-6 flex flex-col justify-between gap-3 sm:flex-row">
        <a href="{{ route('user.pembayaran.show', $pendaftaran) }}"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
            Ke Pembayaran
        </a>
        <a href="{{ route('user.pendaftaran.status', $pendaftaran) }}"
            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
            Lihat Status
        </a>
    </div>
@endsection
