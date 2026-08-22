<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'PPDB'); ?> - SD IT NURUL UMMAH TIGO JANGKO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="<?php echo e(asset('storage/logo.jpeg')); ?>">
    <style>
        :root {
            --primary: #1a6b3a;
            --secondary: #148f77;
            --accent: #f39c12;
        }

        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── Sidebar utama ── */
        .sidebar {
            background: var(--primary);
            min-height: 100vh;
            padding-top: 1rem;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 10px 20px;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .badge-notif {
            background: var(--accent);
            color: #000;
        }

        /* ── Sidebar bottom: profil + logout ── */
        .sidebar-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, .15);
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        /* Tombol profil (bisa diklik) */
        .sidebar-profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            text-decoration: none;
            transition: background .15s;
            width: 100%;
        }

        .sidebar-profile-btn:hover {
            background: rgba(255, 255, 255, .08);
        }

        /* Avatar inisial nama */
        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-username {
            font-size: .82rem;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }

        .sidebar-role {
            font-size: .68rem;
            color: rgba(255, 255, 255, .5);
        }

        /* Tombol logout */
        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            width: 100%;
            border: none;
            border-top: 1px solid rgba(255, 255, 255, .08);
            background: transparent;
            color: rgba(255, 255, 255, .65);
            font-size: .82rem;
            font-family: 'Segoe UI', sans-serif;
            cursor: pointer;
            text-align: left;
            transition: background .15s, color .15s;
        }

        .sidebar-logout-btn:hover {
            background: rgba(220, 53, 69, .3);
            color: #fff;
        }

        /* ── Konten utama ── */
        .main-content {
            padding: 2rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: static;
            }

            .sidebar-bottom {
                position: static;
                border-top: 1px solid rgba(255, 255, 255, .08);
                background: rgba(0, 0, 0, .1);
            }

            .main-content {
                padding: 1rem;
            }
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-success {
            background: var(--secondary);
            border-color: var(--secondary);
        }

        .status-draft {
            color: #6c757d;
        }

        .status-submitted {
            color: #0d6efd;
        }

        .status-review {
            color: #fd7e14;
        }

        .status-lulus {
            color: #198754;
            font-weight: bold;
        }

        .status-tidak_lulus {
            color: #dc3545;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            
            <div class="col-md-2 sidebar p-0 d-none d-md-flex">

                
                <div class="brand">
                    <img src="<?php echo e(asset('storage/logo.jpeg')); ?>" alt="Logo SD IT Nurul Ummahtigo Jangko"
                        style="height: 50px; margin-bottom: 10px;">
                    PPDB SD IT NURUL UMMAH TIGO JANGKO
                    <small class="d-block" style="font-size:.7rem;font-weight:400;opacity:.7">
                        <?php if(auth()->user()->isAdmin()): ?>
                            Admin
                        <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                            Kepala Sekolah
                        <?php else: ?>
                            Dashboard P registrant
                        <?php endif; ?>
                    </small>
                </div>

                
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.pendaftaran.*') ? 'active' : ''); ?>">
                        <i class="bi bi-people me-2"></i> Data Pendaftar
                    </a>
                    <a href="<?php echo e(route('admin.bank.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.bank.*') ? 'active' : ''); ?>">
                        <i class="bi bi-building-check me-2"></i> Rekening Bank
                    </a>
                    <a href="<?php echo e(route('admin.notifikasi.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.notifikasi.*') ? 'active' : ''); ?>">
                        <i class="bi bi-bell me-2"></i> Notifikasi Terkirim
                    </a>
                    <a href="<?php echo e(route('admin.export-excel')); ?>">
                        <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                    </a>
                    

                    <a href="<?php echo e(route('admin.pengaturan.index')); ?>"
                        class="<?php echo e(request()->routeIs('admin.pengaturan.*') ? 'active' : ''); ?>">
                        <i class="bi bi-gear me-2"></i> Pengaturan PPDB
                    </a>


                    
                <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                    <a href="<?php echo e(route('kepala_sekolah.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('kepala_sekolah.dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('kepala_sekolah.pendaftar')); ?>"
                        class="<?php echo e(request()->routeIs('kepala_sekolah.pendaftar') ? 'active' : ''); ?>">
                        <i class="bi bi-people me-2"></i> Data Pendaftar
                    </a>
                    <a href="<?php echo e(route('kepala_sekolah.export')); ?>">
                        <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                    </a>

                    
                    <div
                        style="margin:8px;padding:10px;background:rgba(255,255,255,.08);border-radius:8px;font-size:.75rem;color:rgba(255,255,255,.6)">
                        <i class="bi bi-eye me-1"></i>
                        Mode Monitoring — tidak dapat mengubah data
                    </div>

                    
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('user.dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-house me-2"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('user.pendaftaran.index')); ?>"
                        class="<?php echo e(request()->routeIs('user.pendaftaran.*') ? 'active' : ''); ?>">
                        <i class="bi bi-file-earmark-text me-2"></i> Pendaftaran Saya
                    </a>
                    <a href="<?php echo e(route('user.notifikasi.index')); ?>"
                        class="<?php echo e(request()->routeIs('user.notifikasi.*') ? 'active' : ''); ?>">
                        <i class="bi bi-bell me-2"></i> Notifikasi
                        <?php if(auth()->user()->notifikasiTidakTerbaca() > 0): ?>
                            <span class="badge badge-notif float-end">
                                <?php echo e(auth()->user()->notifikasiTidakTerbaca()); ?>

                            </span>
                        <?php endif; ?>
                    </a>

                <?php endif; ?>

                
                <div class="sidebar-bottom">

                    
                    <?php if(auth()->user()->isAdmin()): ?>
                        
                        <a href="<?php echo e(route('admin.profil.show')); ?>" class="sidebar-profile-btn">
                        <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                            
                            <a href="<?php echo e(route('kepala_sekolah.dashboard')); ?>" class="sidebar-profile-btn">
                            <?php else: ?>
                                
                                <a href="<?php echo e(route('user.profil.show')); ?>" class="sidebar-profile-btn">
                    <?php endif; ?>

                    
                    <div class="sidebar-avatar">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>

                    
                    <div style="min-width:0; flex:1;">
                        <div class="sidebar-username">
                            <?php echo e(auth()->user()->name); ?>

                        </div>
                        <div class="sidebar-role">
                            <?php if(auth()->user()->isAdmin()): ?>
                                Administrator
                            <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                                Kepala Sekolah
                            <?php else: ?>
                                P registrant
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <i class="bi bi-box-arrow-up-right"
                        style="font-size:.7rem; color:rgba(255,255,255,.35); flex-shrink:0;"></i>

                    </a>

                    
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-logout-btn">
                            <i class="bi bi-box-arrow-left" style="font-size:.9rem;"></i>
                            Logout
                        </button>
                    </form>

                </div>
            </div>

            <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar"
                aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <div class="sidebar p-0" style="min-height: 100%; position: static;">
                        <div class="brand" style="border-bottom: none;">
                            <img src="<?php echo e(asset('storage/logo.jpeg')); ?>" alt="Logo SD IT Nurul Ummahtigo Jangko"
                                style="height: 45px; margin-bottom: 10px; display:block;">
                            PPDB SD IT NURUL UMMAH TIGO JANGKO
                            <small class="d-block" style="font-size:.7rem;font-weight:400;opacity:.7">
                                <?php if(auth()->user()->isAdmin()): ?>
                                    Admin
                                <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                                    Kepala Sekolah
                                <?php else: ?>
                                    Dashboard P registrant
                                <?php endif; ?>
                            </small>
                        </div>

                        
                        <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>"
                                class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                            <a href="<?php echo e(route('admin.pendaftaran.index')); ?>"
                                class="<?php echo e(request()->routeIs('admin.pendaftaran.*') ? 'active' : ''); ?>">
                                <i class="bi bi-people me-2"></i> Data Pendaftar
                            </a>
                            <a href="<?php echo e(route('admin.notifikasi.index')); ?>"
                                class="<?php echo e(request()->routeIs('admin.notifikasi.*') ? 'active' : ''); ?>">
                                <i class="bi bi-bell me-2"></i> Notifikasi Terkirim
                            </a>
                            <a href="<?php echo e(route('admin.export-excel')); ?>">
                                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                            </a>
                            <a href="<?php echo e(route('admin.pengaturan.index')); ?>"
                                class="<?php echo e(request()->routeIs('admin.pengaturan.*') ? 'active' : ''); ?>">
                                <i class="bi bi-gear me-2"></i> Pengaturan PPDB
                            </a>
                        <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                            <a href="<?php echo e(route('kepala_sekolah.dashboard')); ?>"
                                class="<?php echo e(request()->routeIs('kepala_sekolah.dashboard') ? 'active' : ''); ?>">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                            <a href="<?php echo e(route('kepala_sekolah.pendaftar')); ?>"
                                class="<?php echo e(request()->routeIs('kepala_sekolah.pendaftar') ? 'active' : ''); ?>">
                                <i class="bi bi-people me-2"></i> Data Pendaftar
                            </a>
                            <a href="<?php echo e(route('kepala_sekolah.export')); ?>">
                                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('user.dashboard')); ?>"
                                class="<?php echo e(request()->routeIs('user.dashboard') ? 'active' : ''); ?>">
                                <i class="bi bi-house me-2"></i> Dashboard
                            </a>
                            <a href="<?php echo e(route('user.pendaftaran.index')); ?>"
                                class="<?php echo e(request()->routeIs('user.pendaftaran.*') ? 'active' : ''); ?>">
                                <i class="bi bi-file-earmark-text me-2"></i> Pendaftaran Saya
                            </a>
                            <a href="<?php echo e(route('user.notifikasi.index')); ?>"
                                class="<?php echo e(request()->routeIs('user.notifikasi.*') ? 'active' : ''); ?>">
                                <i class="bi bi-bell me-2"></i> Notifikasi
                                <?php if(auth()->user()->notifikasiTidakTerbaca() > 0): ?>
                                    <span class="badge badge-notif float-end">
                                        <?php echo e(auth()->user()->notifikasiTidakTerbaca()); ?>

                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>

                        <div class="sidebar-bottom">
                            <?php if(auth()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('admin.profil.show')); ?>" class="sidebar-profile-btn">
                                <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                                    <a href="<?php echo e(route('kepala_sekolah.dashboard')); ?>" class="sidebar-profile-btn">
                                    <?php else: ?>
                                        <a href="<?php echo e(route('user.profil.show')); ?>" class="sidebar-profile-btn">
                            <?php endif; ?>

                            <div class="sidebar-avatar">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </div>
                            <div style="min-width:0; flex:1;">
                                <div class="sidebar-username">
                                    <?php echo e(auth()->user()->name); ?>

                                </div>
                                <div class="sidebar-role">
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        Administrator
                                    <?php elseif(auth()->user()->isKepalaSekolah()): ?>
                                        Kepala Sekolah
                                    <?php else: ?>
                                        P registrant
                                    <?php endif; ?>
                                </div>
                            </div>
                            <i class="bi bi-box-arrow-up-right"
                                style="font-size:.7rem; color:rgba(255,255,255,.35); flex-shrink:0;"></i>

                            </a>

                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="sidebar-logout-btn">
                                    <i class="bi bi-box-arrow-left" style="font-size:.9rem;"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            

            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-3 d-md-none">
                    <button class="btn-outline-success" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="bi bi-list me-1"></i> Menu
                    </button>
                    <span class="text-muted small">Sentuh menu untuk membuka navigasi.</span>
                </div>

                
                <?php $__currentLoopData = ['success', 'error', 'info', 'warning']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(session($type)): ?>
                        <div class="alert alert-<?php echo e($type === 'error' ? 'danger' : $type); ?> alert-dismissible fade show"
                            role="alert">
                            <?php echo e(session($type)); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/layouts/app.blade.php ENDPATH**/ ?>