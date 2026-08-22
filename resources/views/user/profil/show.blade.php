@extends('layouts.app')
@section('title', 'Profil Saya')

@push('styles')
<style>
.profil-avatar {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, #1a6b3a, #148f77);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.form-label { font-size: .82rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
.form-control {
    border: 1.5px solid #e0e8f0; border-radius: 10px;
    font-size: .88rem; background: #f8fafc;
    transition: border-color .2s, box-shadow .2s;
}
.form-control:focus {
    border-color: #1a6b3a;
    box-shadow: 0 0 0 3px rgba(26,107,58,.1);
    background: #fff;
}
.form-control:disabled { background: #f0f4f8; color: #6c757d; }
.section-card {
    background: #fff; border: 0.5px solid #e0e8f0;
    border-radius: 14px; overflow: hidden; margin-bottom: 1rem;
}
.section-head {
    padding: 14px 20px; border-bottom: 1px solid #e0e8f0;
    background: #f8fafc; display: flex; align-items: center; gap: 8px;
    font-size: .9rem; font-weight: 600; color: #1a6b3a;
}
.section-body { padding: 20px; }
.btn-simpan {
    background: #1a6b3a; color: #fff; border: none;
    border-radius: 10px; padding: 10px 24px;
    font-size: .88rem; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: background .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.btn-simpan:hover { background: #145230; }
.btn-password {
    background: #fff3cd; color: #7c5700; border: 1.5px solid #f39c12;
    border-radius: 10px; padding: 10px 24px;
    font-size: .88rem; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: background .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.btn-password:hover { background: #fef3c7; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">
        <i class="bi bi-person-circle me-2" style="color:#1a6b3a"></i>
        Profil Saya
    </h5>
</div>

{{-- Alert (session-based flash sudah ditampilkan otomatis oleh layouts.app) --}}

<div class="row g-3" style="max-width:700px">
<div class="col-12">

    {{-- Card Info Akun --}}
    <div class="section-card">
        <div class="section-head">
            <i class="bi bi-person-fill"></i> Informasi Akun
        </div>
        <div class="section-body">

            {{-- Avatar + Info --}}
            <div class="d-flex align-items-center gap-3 mb-4 pb-3"
                 style="border-bottom:1px solid #f0f4f8">
                <div class="profil-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:1.1rem;font-weight:600">
                        {{ auth()->user()->name }}
                    </div>
                    <div style="font-size:.82rem;color:#6c757d">
                        {{ auth()->user()->email }}
                    </div>
                    <span class="badge mt-1"
                          style="background:#e8f5ee;color:#1a6b3a;font-size:.72rem">
                        <i class="bi bi-person me-1"></i>
                        Pendaftar
                    </span>
                </div>
            </div>

            {{-- Form Edit Profil --}}
            <form action="{{ route('user.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">NIK (16 Digit)</label>
                        <input type="text" name="nik"
                               class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik', $user->nik) }}"
                               placeholder="Masukkan 16 digit NIK">
                        @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div style="font-size:.75rem;color:#9ca3af;margin-top:4px">
                            NIK digunakan sebagai identitas utama pendaftar.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $user->no_hp) }}"
                               placeholder="Contoh: 08123456789" required>
                        @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn-simpan">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Card Ganti Password --}}
    <div class="section-card">
        <div class="section-head" style="color:#7c5700">
            <i class="bi bi-shield-lock"></i> Ganti Password
        </div>
        <div class="section-body">

            <div class="alert py-2 mb-3"
                 style="background:#fff8e1;border:1px solid #f39c12;border-radius:8px;font-size:.82rem;color:#7c5700">
                <i class="bi bi-info-circle me-1"></i>
                Gunakan password yang kuat dan tidak mudah ditebak. Minimal 8 karakter.
            </div>

            <form action="{{ route('user.profil.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama"
                               class="form-control @error('password_lama') is-invalid @enderror"
                               placeholder="Masukkan password saat ini" required>
                        @error('password_lama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 karakter" required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password baru" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn-password">
                        <i class="bi bi-key"></i> Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>

@endsection
