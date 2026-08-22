@extends('layouts.app')
@section('title', 'Tambah Admin')

@section('content')
<div class="card" style="max-width:520px;margin:auto">
    <div class="card-header d-flex justify-content-between">
        <h6 class="mb-0"><i class="bi bi-person-plus me-1"></i> Tambah Akun Admin Baru</h6>
        <a href="{{ route('admin.manajemen-admin.index') }}" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.manajemen-admin.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">No. HP <span class="text-danger">*</span></label>
                <input type="text" name="no_hp"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp') }}" required>
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       minlength="8" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Minimal 8 karakter.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="alert alert-info py-2" style="font-size:.85rem">
                <i class="bi bi-info-circle me-1"></i>
                Akun admin baru akan langsung aktif tanpa perlu verifikasi email.
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-plus-circle me-1"></i> Buat Akun Admin
            </button>
        </form>
    </div>
</div>
@endsection
