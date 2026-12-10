@extends('layouts.app')
@section('title', 'Tambah Admin')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('kepala_sekolah.manajemen-admin.index') }}"
                class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition-colors hover:text-emerald-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Manajemen Admin
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Akun Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Masukkan informasi akun panitia PPDB yang baru.</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <form action="{{ route('kepala_sekolah.manajemen-admin.store') }}" method="POST" class="space-y-5 p-6">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-2 @error('name') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email <span class="text-rose-600">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-2 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_hp" class="mb-1.5 block text-sm font-medium text-slate-700">No. HP <span class="text-rose-600">*</span></label>
                    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-2 @error('no_hp') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('no_hp') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password <span class="text-rose-600">*</span></label>
                    <input id="password" type="password" name="password" minlength="8" required
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-2 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-300 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror">
                    @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <p class="mt-1.5 text-xs text-slate-500">Minimal 8 karakter.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div class="flex items-start gap-3 rounded-lg border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
                    </svg>
                    <p>Akun admin baru akan langsung aktif tanpa perlu verifikasi email.</p>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                        Buat Akun Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
