<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB') - SD IT NURUL UMMAH TIGO JANGKO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #1a6b3a;
            --primary-dark: #145230;
            --secondary: #148f77;
            --accent: #f39c12;
        }

        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }

        /* ── Sidebar ── */
        .sidebar {
            background: var(--primary);
            min-height: 100vh;
            padding-top: 1rem;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 10px 20px;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .sidebar a {
            color: rgba(255,255,255,.85);
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.15);
            color: #fff;
        }

        .badge-notif { background: var(--accent); color: #000; }

        /* ── Sidebar bottom: profil + logout ── */
        .sidebar-bottom {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: rgba(0,0,0,.15);
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .sidebar-profile-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; text-decoration: none;
            transition: background .15s; width: 100%;
        }
        .sidebar-profile-btn:hover { background: rgba(255,255,255,.08); }

        .sidebar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; font-weight: 700; color: #fff; flex-shrink: 0;
        }

        .sidebar-username {
            font-size: .82rem; font-weight: 600; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            max-width: 120px;
        }

        .sidebar-role { font-size: .68rem; color: rgba(255,255,255,.5); }

        .sidebar-logout-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 16px; width: 100%;
            border: none; border-top: 1px solid rgba(255,255,255,.08);
            background: transparent; color: rgba(255,255,255,.65);
            font-size: .82rem; font-family: 'Segoe UI', sans-serif;
            cursor: pointer; text-align: left;
            transition: background .15s, color .15s;
        }
        .sidebar-logout-btn:hover {
            background: rgba(220,53,69,.3); color: #fff;
        }

        /* ── Main content ── */
        .main-content { padding: 2rem; }

        .card {
            border: none; border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
        }

        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-success { background: var(--secondary); border-color: var(--secondary); }

        .status-draft       { color: #6c757d; }
        .status-submitted   { color: #0d6efd; }
        .status-review      { color: #fd7e14; }
        .status-lulus       { color: #198754; font-weight: bold; }
        .status-tidak_lulus { color: #dc3545; }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
<div class="row">

    {{-- ══════════════════════════════
         SIDEBAR
    ══════════════════════════════ --}}
    <div class="col-md-2 sidebar p-0">

        {{-- Brand --}}
        <div class="brand">
            <i class="bi bi-mortarboard-fill"></i><br>
            PPDB SD IT NURUL UMMAH TIGO JANGKO
            <small class="d-block" style="font-size:.7rem;font-weight:400;opacity:.7">
                @if(auth()->user()->isAdmin())
                    Admin
                @elseif(auth()->user()->isKepalaSekolah())
                    Kepala Sekolah
                @else
                    Dashboard Pendaftar
                @endif
            </small>
        </div>

        {{-- ── Menu Admin ── --}}
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="{{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Data Pendaftar
            </a>
            <a href="{{ route('admin.notifikasi.index') }}"
               class="{{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }}">
                <i class="bi bi-bell me-2"></i> Notifikasi Terkirim
            </a>
            <a href="{{ route('admin.pengaturan.index') }}"
               class="{{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                <i class="bi bi-gear me-2"></i> Pengaturan PPDB
            </a>

        {{-- ── Menu Kepala Sekolah ── --}}
        @elseif(auth()->user()->isKepalaSekolah())
            <a href="{{ route('kepala_sekolah.dashboard') }}"
               class="{{ request()->routeIs('kepala_sekolah.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('kepala_sekolah.pendaftar') }}"
               class="{{ request()->routeIs('kepala_sekolah.pendaftar') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Data Pendaftar
            </a>
            <a href="{{ route('kepala_sekolah.export') }}">
                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
            </a>
            <a href="{{ route('kepala_sekolah.manajemen-admin.index') }}"
               class="{{ request()->routeIs('kepala_sekolah.manajemen-admin.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear me-2"></i> Manajemen Admin
            </a>
            <a href="{{ route('kepala_sekolah.profil.show') }}"
               class="{{ request()->routeIs('kepala_sekolah.profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle me-2"></i> Profil Saya
            </a>

            {{-- Info role --}}
            <div style="margin:8px;padding:10px;background:rgba(255,255,255,.08);
                        border-radius:8px;font-size:.75rem;color:rgba(255,255,255,.6)">
                <i class="bi bi-eye me-1"></i>
                Mode Monitoring — tidak dapat mengubah data
            </div>

        {{-- ── Menu User ── --}}
        @else
            <a href="{{ route('user.dashboard') }}"
               class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house me-2"></i> Dashboard
            </a>
            <a href="{{ route('user.pendaftaran.index') }}"
               class="{{ request()->routeIs('user.pendaftaran.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text me-2"></i> Pendaftaran Saya
            </a>
            <a href="{{ route('user.notifikasi.index') }}"
               class="{{ request()->routeIs('user.notifikasi.*') ? 'active' : '' }}">
                <i class="bi bi-bell me-2"></i> Notifikasi
                @if(auth()->user()->notifikasiTidakTerbaca() > 0)
                    <span class="badge badge-notif float-end">
                        {{ auth()->user()->notifikasiTidakTerbaca() }}
                    </span>
                @endif
            </a>
            <a href="{{ route('user.profil.show') }}"
               class="{{ request()->routeIs('user.profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle me-2"></i> Profil Saya
            </a>
        @endif

        {{-- ── Sidebar Bottom: Profil + Logout ── --}}
        <div class="sidebar-bottom">

            {{-- Tombol profil (klik ke halaman profil) --}}
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.profil.show') }}"
                   class="sidebar-profile-btn">
            @elseif(auth()->user()->isKepalaSekolah())
                <a href="{{ route('kepala_sekolah.profil.show') }}"
                   class="sidebar-profile-btn">
            @else
                <a href="{{ route('user.profil.show') }}"
                   class="sidebar-profile-btn">
            @endif

                {{-- Avatar inisial --}}
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                {{-- Nama & role --}}
                <div style="min-width:0;flex:1">
                    <div class="sidebar-username">{{ auth()->user()->name }}</div>
                    <div class="sidebar-role">
                        @if(auth()->user()->isAdmin()) Administrator
                        @elseif(auth()->user()->isKepalaSekolah()) Kepala Sekolah
                        @else Pendaftar
                        @endif
                    </div>
                </div>

                <i class="bi bi-box-arrow-up-right"
                   style="font-size:.7rem;color:rgba(255,255,255,.35);flex-shrink:0"></i>
            </a>

            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <i class="bi bi-box-arrow-left" style="font-size:.9rem"></i>
                    Logout
                </button>
            </form>

        </div>
    </div>
    {{-- /SIDEBAR --}}

    {{-- ══════════════════════════════
         MAIN CONTENT
    ══════════════════════════════ --}}
    <div class="col-md-10 main-content">

        {{-- Flash messages --}}
        @foreach(['success','error','info','warning'] as $type)
            @if(session($type))
            <div class="alert alert-{{ $type==='error'?'danger':$type }} alert-dismissible fade show"
                 role="alert">
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
        @endforeach

        @yield('content')
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
