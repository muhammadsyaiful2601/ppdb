@extends('layouts.app')
@section('title', 'Manajemen Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Manajemen Akun Admin</h5>
        <small class="text-muted">Kelola akun panitia PPDB</small>
    </div>
    <a href="{{ route('admin.manajemen-admin.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Admin
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Bergabung</th>
                    <th>Status Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;
                                        background:#1a5276;color:#fff;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:13px;font-weight:600;flex-shrink:0">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $admin->name }}</div>
                                @if($admin->id === auth()->id())
                                <small class="text-muted">(Anda)</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->no_hp ?? '-' }}</td>
                    <td>{{ $admin->created_at->format('d M Y') }}</td>
                    <td>
                        @if($admin->hasVerifiedEmail())
                            <span class="badge bg-success">✓ Terverifikasi</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.manajemen-admin.edit', $admin) }}"
                               class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($admin->id !== auth()->id())
                            <form action="{{ route('admin.manajemen-admin.destroy', $admin) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus akun admin {{ $admin->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada akun admin</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
