@extends('layouts.app')
@section('title', 'Kelola Jadwal PPDB')

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Kelola Jadwal PPDB</h1>
            <p class="mt-1 text-sm text-slate-500">Atur jadwal yang tampil di halaman utama, biaya, dan status pendaftaran.</p>
        </div>
        <a href="{{ $backUrl }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <p class="font-semibold">Periksa kembali data berikut:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route($saveRoute) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <h2 class="mb-4 text-base font-semibold text-slate-800">Judul Bagian Jadwal</h2>
            <div class="grid gap-4">
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-700">Judul</span>
                    <input type="text" name="judul" value="{{ old('judul', $judul) }}" required maxlength="150"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-slate-700">Keterangan</span>
                    <textarea name="deskripsi" rows="2" maxlength="500"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">{{ old('deskripsi', $deskripsi) }}</textarea>
                </label>
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <h2 class="mb-1 text-base font-semibold text-slate-800">Tanggal dan Biaya Pendaftaran</h2>
            <p class="mb-4 text-sm text-slate-500">Perubahan tanggal juga berlaku pada periode pendaftaran sistem.</p>

            @forelse ($pengaturans as $pengaturan)
                @php $settingsKey = 'spmb.' . $pengaturan->id; @endphp
                <div class="mb-4 rounded-lg border border-slate-200 p-4 last:mb-0">
                    <h3 class="mb-3 text-sm font-semibold text-slate-700">{{ $pengaturan->jenjang }} — {{ $pengaturan->tahun_ajaran }}</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1 block text-sm font-medium text-slate-700">Tanggal buka</span>
                            <input type="date" name="{{ $settingsKey }}[tanggal_buka]"
                                value="{{ old($settingsKey . '.tanggal_buka', $pengaturan->tanggal_buka?->format('Y-m-d')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @if ($errors->first($settingsKey . '.tanggal_buka'))
                                <span class="mt-1 block text-xs text-rose-600">{{ $errors->first($settingsKey . '.tanggal_buka') }}</span>
                            @endif
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-sm font-medium text-slate-700">Tanggal tutup</span>
                            <input type="date" name="{{ $settingsKey }}[tanggal_tutup]"
                                value="{{ old($settingsKey . '.tanggal_tutup', $pengaturan->tanggal_tutup?->format('Y-m-d')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @if ($errors->first($settingsKey . '.tanggal_tutup'))
                                <span class="mt-1 block text-xs text-rose-600">{{ $errors->first($settingsKey . '.tanggal_tutup') }}</span>
                            @endif
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-sm font-medium text-slate-700">Biaya pendaftaran (Rp)</span>
                            <input type="number" name="{{ $settingsKey }}[biaya_pendaftaran]" min="0" step="1000"
                                value="{{ old($settingsKey . '.biaya_pendaftaran', $pengaturan->biaya_pendaftaran) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </label>
                        <div>
                            <span class="mb-2 block text-sm font-medium text-slate-700">Status pendaftaran</span>
                            <input type="hidden" name="{{ $settingsKey }}[is_aktif]" value="0">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="{{ $settingsKey }}[is_aktif]" value="1"
                                    @checked(old($settingsKey . '.is_aktif', $pengaturan->is_aktif))
                                    class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                                Pendaftaran dibuka
                            </label>
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-800">Pengaturan PPDB belum tersedia. Tambahkan pengaturan jenjang terlebih dahulu.</p>
            @endforelse
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <h2 class="mb-1 text-base font-semibold text-slate-800">Kartu Buka dan Tutup Pendaftaran</h2>
            <p class="mb-4 text-sm text-slate-500">Tanggal kartu mengikuti tanggal pendaftaran di atas; teksnya dapat diubah di sini.</p>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($registrationCards as $urut => $card)
                    <div class="rounded-lg border border-slate-200 p-4">
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">{{ $urut === 1 ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup' }}</h3>
                        <label class="mb-3 block">
                            <span class="mb-1 block text-sm text-slate-600">Nama tahapan</span>
                            <input type="text" name="registration[{{ $urut }}][event]"
                                value="{{ old('registration.' . $urut . '.event', $card['event']) }}" required maxlength="100"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-sm text-slate-600">Keterangan</span>
                            <input type="text" name="registration[{{ $urut }}][detail]"
                                value="{{ old('registration.' . $urut . '.detail', $card['detail']) }}" maxlength="200"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </label>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-800">Tahapan Jadwal Lainnya</h2>
                    <p class="mt-1 text-sm text-slate-500">Tambah, ubah, atau hapus kartu jadwal yang tampil di halaman utama.</p>
                </div>
                <button type="button" id="addMilestone" class="rounded-lg border border-emerald-700 px-3 py-2 text-sm font-medium text-emerald-800 hover:bg-emerald-50">
                    + Tambah tahapan
                </button>
            </div>

            <div id="milestones" class="space-y-4">
                @foreach ($milestones as $index => $milestone)
                    <div class="milestone rounded-lg border border-slate-200 p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="milestone-title text-sm font-semibold text-slate-700">Tahapan {{ $loop->iteration }}</h3>
                            <button type="button" class="remove-milestone text-sm font-medium text-rose-600 hover:text-rose-800">Hapus</button>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach (['angka' => 'Tanggal / angka', 'bulan' => 'Bulan / tahun', 'event' => 'Nama tahapan', 'detail' => 'Keterangan'] as $key => $label)
                                <label class="block">
                                    <span class="mb-1 block text-sm text-slate-600">{{ $label }}</span>
                                    <input type="text" name="items[{{ $index }}][{{ $key }}]"
                                        value="{{ old('items.' . $index . '.' . $key, $milestone[$key] ?? '') }}"
                                        @required($key !== 'detail') maxlength="{{ $key === 'event' ? 100 : ($key === 'detail' ? 200 : ($key === 'bulan' ? 50 : 30)) }}"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            @error('items')
                <p class="mt-3 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </section>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const container = document.getElementById('milestones');
    const addButton = document.getElementById('addMilestone');
    const maxItems = 8;

    function updateMilestoneNames() {
        container.querySelectorAll('.milestone').forEach((card, index) => {
            card.querySelector('.milestone-title').textContent = `Tahapan ${index + 1}`;
            card.querySelectorAll('input').forEach((input) => {
                input.name = input.name.replace(/items\[\d+\]/, `items[${index}]`);
            });
        });
        addButton.disabled = container.querySelectorAll('.milestone').length >= maxItems;
        addButton.classList.toggle('cursor-not-allowed', addButton.disabled);
        addButton.classList.toggle('opacity-50', addButton.disabled);
    }

    container.addEventListener('click', (event) => {
        if (event.target.closest('.remove-milestone')) {
            event.target.closest('.milestone').remove();
            updateMilestoneNames();
        }
    });

    addButton.addEventListener('click', () => {
        if (container.querySelectorAll('.milestone').length >= maxItems) return;

        const index = container.querySelectorAll('.milestone').length;
        const card = document.createElement('div');
        card.className = 'milestone rounded-lg border border-slate-200 p-4';
        card.innerHTML = `
            <div class="mb-3 flex items-center justify-between">
                <h3 class="milestone-title text-sm font-semibold text-slate-700">Tahapan</h3>
                <button type="button" class="remove-milestone text-sm font-medium text-rose-600 hover:text-rose-800">Hapus</button>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block"><span class="mb-1 block text-sm text-slate-600">Tanggal / angka</span>
                    <input type="text" name="items[${index}][angka]" required maxlength="30" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                <label class="block"><span class="mb-1 block text-sm text-slate-600">Bulan / tahun</span>
                    <input type="text" name="items[${index}][bulan]" required maxlength="50" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                <label class="block"><span class="mb-1 block text-sm text-slate-600">Nama tahapan</span>
                    <input type="text" name="items[${index}][event]" required maxlength="100" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                <label class="block"><span class="mb-1 block text-sm text-slate-600">Keterangan</span>
                    <input type="text" name="items[${index}][detail]" maxlength="200" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
            </div>`;
        container.appendChild(card);
        updateMilestoneNames();
    });

    updateMilestoneNames();
})();
</script>
@endpush
