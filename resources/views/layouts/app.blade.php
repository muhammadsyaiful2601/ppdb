<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB') - SD IT NURUL UMMAH TIGO JANGKO</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo.jpeg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ECFDF5',
                            700: '#0F766E',
                        },
                        slate: {
                            50: '#F8FAFC',
                            100: '#F1F5F9',
                            200: '#E2E8F0',
                            500: '#64748B',
                            600: '#475569',
                            900: '#0F172A',
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen">

    <div class="flex flex-col md:flex-row h-screen">

            {{-- ══════════════════════════════
                 SIDEBAR
            ══════════════════════════════ --}}
            <aside class="md:flex-none w-64 bg-white border-r border-slate-200 flex flex-col h-full z-20" aria-label="Sidebar navigasi">

            {{-- Brand header --}}
            <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-200">
                <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-700 font-bold text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-semibold text-slate-900 leading-tight">PPDB Online</h1>
                    <p class="text-xs text-slate-500 leading-tight">SD IT Nurul Ummah</p>
                </div>
            </div>

            {{-- Navigation menu --}}
            <nav class="flex-1 py-4 px-3 space-y-1 overflow-y-auto">
                @php
                    $isAdmin = auth()->user()->isAdmin();
                    $isKepala = auth()->user()->isKepalaSekolah();
                @endphp

                {{-- Menu Admin --}}
                @if ($isAdmin)
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors"
                        aria-current="page">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.pendaftaran.index') }}"
                        class="{{ request()->routeIs('admin.pendaftaran.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Data Pendaftar
                    </a>
                    <a href="{{ route('admin.bank.index') }}"
                        class="{{ request()->routeIs('admin.bank.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Rekening Bank
                    </a>
                    <a href="{{ route('admin.notifikasi.index') }}"
                        class="{{ request()->routeIs('admin.notifikasi.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        Notifikasi Terkirim
                    </a>
                    <a href="{{ route('admin.export-excel') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Excel
                    </a>
                    <a href="{{ route('admin.pengaturan.index') }}"
                        class="{{ request()->routeIs('admin.pengaturan.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Pengaturan PPDB
                    </a>


                    {{-- Menu Kepala Sekolah --}}
                @elseif ($isKepala)
                    <a href="{{ route('kepala_sekolah.dashboard') }}"
                        class="{{ request()->routeIs('kepala_sekolah.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('kepala_sekolah.pendaftar') }}"
                        class="{{ request()->routeIs('kepala_sekolah.pendaftar') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Data Pendaftar
                    </a>
                    <a href="{{ route('kepala_sekolah.export') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Excel
                    </a>

                    {{-- Info role --}}
                    <div class="mx-4 mt-2 mb-2 px-3 py-2 bg-slate-50/50 border border-slate-100 rounded-lg">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Mode Monitoring — tidak dapat mengubah data
                        </div>
                    </div>

                    {{-- Menu User --}}
                @else
                    <a href="{{ route('user.dashboard') }}"
                        class="{{ request()->routeIs('user.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('user.pendaftaran.index') }}"
                        class="{{ request()->routeIs('user.pendaftaran.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Pendaftaran Saya
                    </a>
                    <a href="{{ route('user.notifikasi.index') }}"
                        class="{{ request()->routeIs('user.notifikasi.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}
                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        Notifikasi
                        @if (auth()->user()->notifikasiTidakTerbaca() > 0)
                            <span class="ml-auto px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-bold">
                                {{ auth()->user()->notifikasiTidakTerbaca() }}
                            </span>
                        @endif
                    </a>
                @endif
            </nav>

            {{-- Sidebar bottom: profil + logout --}}
            <div class="p-4 border-t border-slate-200 bg-slate-50/50 flex-shrink-0">
                <div class="flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer group">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-semibold text-xs group-hover:bg-emerald-200 transition-colors">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-slate-900 truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-500 truncate">
                            @if ($isAdmin)
                                Administrator
                            @elseif ($isKepala)
                                Kepala Sekolah
                            @else
                                P registrant
                            @endif
                        </div>
                    </div>
                    <i class="bi bi-box-arrow-up-right text-slate-400 w-4 h-4 flex-shrink-0 group-hover:text-emerald-600 transition-colors"></i>
                </div>

                @if ($isAdmin)
                    <a href="{{ route('admin.profil.show') }}" class="block w-full">
                @elseif ($isKepala)
                    <a href="{{ route('kepala_sekolah.dashboard') }}" class="block w-full">
                @else
                    <a href="{{ route('user.profil.show') }}" class="block w-full">
                @endif
                    <div class="w-full flex items-center gap-2 px-3 py-2 text-sm text-slate-500 hover:bg-slate-100 hover:text-slate-900 rounded-lg transition-colors mt-2">
                        <i class="bi bi-box-arrow-left w-4 h-4"></i>
                        Logout
                    </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                        <button type="submit" id="logout-btn"></button>
                    </form>
                    <script>
                        document.querySelectorAll('a[href="{{ route('admin.profil.show') }}"], a[href="{{ route('user.profil.show') }}"], a[href="{{ route('kepala_sekolah.dashboard') }}"]').forEach(function(el) {
                            el.addEventListener('click', function() { /* normal navigation */ });
                        });
                    </script>
            </div>
        </aside>









                        @endif

                        <div class="sidebar-bottom">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.profil.show') }}" class="sidebar-profile-btn">
                                @elseif(auth()->user()->isKepalaSekolah())
                                    <a href="{{ route('kepala_sekolah.dashboard') }}" class="sidebar-profile-btn">
                                    @else
                                        <a href="{{ route('user.profil.show') }}" class="sidebar-profile-btn">
                            @endif

                            <div class="sidebar-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div style="min-width:0; flex:1;">
                                <div class="sidebar-username">
                                    {{ auth()->user()->name }}
                                </div>
                                <div class="sidebar-role">
                                    @if (auth()->user()->isAdmin())
                                        Administrator
                                    @elseif(auth()->user()->isKepalaSekolah())
                                        Kepala Sekolah
                                    @else
                                        P registrant
                                    @endif
                                </div>
                            </div>
                            <i class="bi bi-box-arrow-up-right"
                                style="font-size:.7rem; color:rgba(255,255,255,.35); flex-shrink:0;"></i>

                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="sidebar-logout-btn">
                                    <i class="bi bi-box-arrow-left" style="font-size:.9rem;"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        {{-- ------------------------------
                 MAIN CONTENT
        ------------------------------ --}}
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 md:p-8 relative z-10" id="main-content">
            {{-- Alert Messages --}}
            @foreach (['success', 'error', 'info', 'warning'] as $type)
                @if (session($type))
                    <div class="mb-6 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 flex items-center gap-3"
                        role="alert">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session() }}
                        <button type="button" class="ml-auto text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
