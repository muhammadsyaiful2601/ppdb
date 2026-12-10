<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'PPDB'); ?> - SD IT NURUL UMMAH TIGO JANGKO</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('storage/logo.jpeg')); ?>">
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
                    boxShadow: {
                        xs: '0 1px 2px 0 rgb(15 23 42 / 0.05)',
                    },
                    backdropBlur: {
                        xs: '2px',
                    },
                }
            }
        }
    </script>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">

    <?php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $isKepala = $user->isKepalaSekolah();
        $profilRoute = $isAdmin
            ? route('admin.profil.show')
            : ($isKepala ? route('kepala_sekolah.profil.show') : route('user.profil.show'));
    ?>

    
    <div class="min-h-screen flex flex-col md:flex-row bg-slate-50">

        
        <aside class="w-full md:w-64 shrink-0 md:sticky md:top-0 md:h-screen flex flex-col justify-between bg-white border-b md:border-b-0 md:border-r border-slate-200 z-20"
               aria-label="Sidebar navigasi">

            
            <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-200 shrink-0">
                <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-700 font-bold text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-sm font-semibold text-slate-900 leading-tight truncate">PPDB Online</h1>
                    <p class="text-xs text-slate-500 leading-tight truncate">SD IT Nurul Ummah</p>
                </div>
            </div>

            
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

                
                <?php if($isAdmin): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors"
                        <?php if(request()->routeIs('admin.dashboard')): ?> aria-current="page" <?php endif; ?>>
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.pendaftaran.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"></path>
                        </svg>
                        Data Pendaftar
                    </a>
                    <a href="<?php echo e(route('admin.bank.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.bank.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Rekening Bank
                    </a>
                    <a href="<?php echo e(route('admin.notifikasi.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.notifikasi.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        Notifikasi Terkirim
                    </a>
                    <a href="<?php echo e(route('admin.export-excel')); ?>"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Excel
                    </a>
                    <a href="<?php echo e(route('admin.pengaturan.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.pengaturan.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Pengaturan PPDB
                    </a>
                
                <?php elseif($isKepala): ?>
                    <a href="<?php echo e(route('kepala_sekolah.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('kepala_sekolah.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('kepala_sekolah.pendaftar')); ?>"
                        class="<?php echo e(request()->routeIs('kepala_sekolah.pendaftar') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"></path>
                        </svg>
                        Data Pendaftar
                    </a>
                    <a href="<?php echo e(route('kepala_sekolah.export')); ?>"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Excel
                    </a>
                    <a href="<?php echo e(route('kepala_sekolah.manajemen-admin.index')); ?>"
                        class="<?php echo e(request()->routeIs('kepala_sekolah.manajemen-admin.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm12 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        Manajemen Admin
                    </a>

                    
                    <div class="mx-1 mt-2 px-3 py-2 bg-slate-50 border border-slate-100 rounded-lg">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Mode Monitoring — tidak dapat mengubah data
                        </div>
                    </div>

                
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('user.dashboard') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('user.pendaftaran.index')); ?>"
                        class="<?php echo e(request()->routeIs('user.pendaftaran.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Pendaftaran Saya
                    </a>
                    <a href="<?php echo e(route('user.notifikasi.index')); ?>"
                        class="<?php echo e(request()->routeIs('user.notifikasi.*') ? 'bg-emerald-50 text-emerald-700 font-medium' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'); ?>

                        flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        Notifikasi
                        <?php if($user->notifikasiTidakTerbaca() > 0): ?>
                            <span class="ml-auto px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-xs font-bold">
                                <?php echo e($user->notifikasiTidakTerbaca()); ?>

                            </span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
            </nav>

            
            <div class="shrink-0 border-t border-slate-200 p-4 bg-slate-50/50">
                <a href="<?php echo e($profilRoute); ?>"
                   class="flex items-center gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-100 transition-colors group">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-semibold text-xs shrink-0 group-hover:bg-emerald-200 transition-colors">
                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-slate-900 truncate"><?php echo e($user->name); ?></div>
                        <div class="text-xs text-slate-500 truncate">
                            <?php if($isAdmin): ?>
                                Administrator
                            <?php elseif($isKepala): ?>
                                Kepala Sekolah
                            <?php else: ?>
                                Pendaftar
                            <?php endif; ?>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 shrink-0 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"></path>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 3h6v6"></path>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 14L21 3"></path>
                    </svg>
                </a>

                <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-1">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 17l5-5-5-5"></path>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 12H9"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        
        <main class="flex-1 min-w-0 p-6 lg:p-8 bg-slate-50" id="main-content">
            
            <?php
                $alertStyles = [
                    'success' => [
                        'box'   => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                        'icon'  => 'text-emerald-600',
                        'close' => 'text-emerald-600/70 hover:text-emerald-800 hover:bg-emerald-100/60',
                    ],
                    'error' => [
                        'box'   => 'bg-rose-50 border-rose-200 text-rose-800',
                        'icon'  => 'text-rose-600',
                        'close' => 'text-rose-600/70 hover:text-rose-800 hover:bg-rose-100/60',
                    ],
                    'warning' => [
                        'box'   => 'bg-amber-50 border-amber-200 text-amber-800',
                        'icon'  => 'text-amber-600',
                        'close' => 'text-amber-600/70 hover:text-amber-800 hover:bg-amber-100/60',
                    ],
                    'info' => [
                        'box'   => 'bg-sky-50 border-sky-200 text-sky-800',
                        'icon'  => 'text-sky-600',
                        'close' => 'text-sky-600/70 hover:text-sky-800 hover:bg-sky-100/60',
                    ],
                ];
            ?>

            <?php $__currentLoopData = $alertStyles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $style): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(session($type)): ?>
                    <div class="mb-6 rounded-xl border px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs transition-all duration-300 <?php echo e($style['box']); ?>"
                        role="alert" data-dismissible-alert data-alert-autodismiss>
                        <div class="flex items-center gap-3 min-w-0">
                            <?php if($type === 'success'): ?>
                                <svg class="w-5 h-5 shrink-0 <?php echo e($style['icon']); ?>" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M8.5 12.5l2.5 2.5 4.5-5"></path>
                                </svg>
                            <?php elseif($type === 'error'): ?>
                                <svg class="w-5 h-5 shrink-0 <?php echo e($style['icon']); ?>" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                </svg>
                            <?php elseif($type === 'warning'): ?>
                                <svg class="w-5 h-5 shrink-0 <?php echo e($style['icon']); ?>" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                    <line x1="12" y1="9" x2="12" y2="13"></line>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                            <?php else: ?>
                                <svg class="w-5 h-5 shrink-0 <?php echo e($style['icon']); ?>" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <line x1="12" y1="11" x2="12" y2="16"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                            <?php endif; ?>

                            <p class="text-sm font-medium leading-relaxed break-words"><?php echo e(session($type)); ?></p>
                        </div>

                        <button type="button" data-alert-close aria-label="Tutup notifikasi"
                                class="shrink-0 -mr-1.5 p-1 rounded-lg transition <?php echo e($style['close']); ?>">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

    <script>
        (function () {
            function dismissAlert(alertBox) {
                if (!alertBox || alertBox.dataset.dismissed === 'true') return;
                alertBox.dataset.dismissed = 'true';

                alertBox.classList.add('opacity-0', '-translate-y-1');
                window.setTimeout(function () {
                    alertBox.remove();
                }, 300);
            }

            document.addEventListener('click', function (event) {
                var closeBtn = event.target.closest('[data-alert-close]');
                if (!closeBtn) return;

                dismissAlert(closeBtn.closest('[data-dismissible-alert]'));
            });

            document.querySelectorAll('[data-alert-autodismiss]').forEach(function (alertBox) {
                var timer = window.setTimeout(function () {
                    dismissAlert(alertBox);
                }, 5000);

                // Jeda hitung otomatis saat kursor berada di atas alert
                alertBox.addEventListener('mouseenter', function () {
                    window.clearTimeout(timer);
                });
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\coding\sditnurulummah\resources\views\layouts\app.blade.php ENDPATH**/ ?>