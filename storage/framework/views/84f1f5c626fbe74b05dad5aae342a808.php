<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PPDB SD IT NURUL UMMAH TIGO JANGKO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* ── Wrapper utama ── */
        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 560px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
        }

        /* ── Panel kiri (logo & info sekolah) ── */
        .auth-left {
            width: 42%;
            background: #1a6b3a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran background */
        .auth-left::before {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            top: -60px;
            right: -60px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(20, 143, 119, .2);
            bottom: -40px;
            left: -40px;
        }

        /* Logo sekolah */
        .school-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            /* Ubah dari cover menjadi contain */
            object-fit: contain;
            /* Tambahkan background putih jika logo asli transparan agar terlihat bersih */
            background: white;
            border: 3px solid rgba(255, 255, 255, .3);
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            /* Tambahkan padding agar logo tidak menempel ke garis border */
            padding: 5px;
        }

        .school-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.4;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .school-jenjang {
            font-size: .8rem;
            color: rgba(255, 255, 255, .65);
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        /* Garis pemisah */
        .divider-ornament {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            max-width: 180px;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
        }

        .divider-ornament::before,
        .divider-ornament::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, .25);
        }

        .divider-ornament span {
            font-size: .65rem;
            color: rgba(255, 255, 255, .4);
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .school-tagline {
            font-size: .78rem;
            color: rgba(255, 255, 255, .55);
            line-height: 1.7;
            max-width: 200px;
            position: relative;
            z-index: 1;
        }

        /* Badge tahun ajaran */
        .spmb-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: rgba(255, 255, 255, .85);
            font-size: .72rem;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 20px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .spmb-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #2ecc71;
            animation: blink 1.8s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .3;
            }
        }

        /* ── Panel kanan (form) ── */
        .auth-right {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 40px;
        }

        .form-heading {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f1f3d;
            margin-bottom: 6px;
        }

        .form-subheading {
            font-size: .85rem;
            color: #6c757d;
            margin-bottom: 28px;
        }

        /* Input styling */
        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .form-control {
            height: 44px;
            border: 1.5px solid #e0e8f0;
            border-radius: 10px;
            font-size: .88rem;
            padding: 0 14px;
            transition: border-color .2s, box-shadow .2s;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: ;
            box-shadow: 0 0 0 3px rgba(26, 82, 118, .1);
            background: #fff;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        /* Input password dengan toggle */
        .input-password-wrap {
            position: relative;
        }

        .input-password-wrap .form-control {
            padding-right: 44px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
            line-height: 1;
        }

        .toggle-password:hover {
            color: #1a6b3a;
        }

        /* Matikan ikon "mata" & "clear" bawaan Microsoft Edge supaya
           tidak dobel dengan tombol toggle-password custom di atas */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        /* Tombol submit */
        .btn-auth {
            height: 46px;
            background: #1a6b3a;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: .9rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: background .2s, transform .1s;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-auth:hover {
            background: #154360;
        }

        .btn-auth:active {
            transform: scale(.98);
        }

        /* Link bawah form */
        .auth-footer-link {
            text-align: center;
            font-size: .82rem;
            color: #6c757d;
            margin-top: 18px;
        }

        .auth-footer-link a {
            color: #1a6b3a;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-link a:hover {
            text-decoration: underline;
        }

        /* Lupa password */
        .forgot-link {
            font-size: .78rem;
            color: #1a6b3a;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Alert error */
        .alert-auth {
            background: #fff5f5;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .82rem;
            color: #b91c1c;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .auth-left {
                display: none;
            }

            .auth-wrapper {
                max-width: 420px;
                border-radius: 16px;
            }

            .auth-right {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        
        <div class="auth-left">

            

            <img src="<?php echo e(asset('storage/logo.jpeg')); ?>" alt="Logo SD IT NURUL UMMAH TIGO JANGKO" class="school-logo">

            <div class="school-name">SD IT NURUL UMMAH TIGO JANGKO</div>
            <div class="school-jenjang">SDIT</div>

            <div class="divider-ornament">
                <span>PPDB Online</span>
            </div>

            <div class="school-tagline">
                Sistem Penerimaan Murid Baru berbasis web untuk semua jenjang pendidikan
            </div>

            <div class="spmb-badge">
                <span class="dot"></span>
                PPDB <?php echo e(date('Y')); ?>/<?php echo e(date('Y') + 1); ?> Dibuka
            </div>

        </div>

        
        <div class="auth-right">

            <div class="form-heading">Selamat Datang 👋</div>
            <div class="form-subheading">Masuk ke akun PPDB Anda untuk melanjutkan</div>

            
            <?php if($errors->any()): ?>
                <div class="alert-auth">
                    <span aria-hidden="true" style="flex-shrink:0;margin-top:1px">!</span>
                    <div>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('status')): ?>
                <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800" role="status">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                
                <div class="mb-3">
                    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="credential">
                        NIK
                    </label>
                    <input type="text" id="credential" name="credential"
                        class="form-control <?php $__errorArgs = ['credential'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('credential')); ?>"
                        placeholder="Masukkan 16 digit NIK" autocomplete="username" autofocus
                        data-lpignore="true" data-1p-ignore data-bwignore="true" data-form-type="other" required>

                    <div id="credentialFeedback" style="font-size:.76rem;margin-top:4px"></div>

                    <?php $__errorArgs = ['credential'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="block text-xs text-rose-600"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

               
<div class="mb-2">
    <div class="flex items-center justify-between mb-1">
        <label class="text-sm font-medium text-slate-700" for="password">Password</label>
        <?php if(Route::has('password.request')): ?>
            <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">
                Lupa password?
            </a>
        <?php endif; ?>
    </div>
    <div class="input-password-wrap">
        <input type="password" id="password" name="password"
            class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
            placeholder="Masukkan password"
            autocomplete="current-password" required>

        
        <button type="button" class="toggle-password" onclick="togglePwd('password', this)">
            <svg id="icon-password" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </button>
    </div>
    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="block text-xs text-rose-600"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
                
                <div class="mb-4 mt-3">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="remember" style="font-size:.82rem;color:#6c757d">
                            Ingat saya
                        </label>
                    </div>
                </div>

                
                <button type="submit" class="btn-auth">
                    Masuk
                </button>

            </form>

            <div class="auth-footer-link">
                Belum punya akun?
                <a href="<?php echo e(route('register')); ?>">Daftar sekarang</a>
            </div>

        </div>
    </div>

    <script>
        function togglePwd(fieldId, btn) {
            const input = document.getElementById(fieldId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                btn.setAttribute('aria-label', 'Tampilkan password');
            }
        }

        // ── Validasi realtime: credential bisa NIK (16 digit) atau email ──
        const credentialInput = document.getElementById('credential');
        const credentialFeedback = document.getElementById('credentialFeedback');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        function validasiCredential() {
            let value = credentialInput.value;

            // Jika input murni angka → dianggap NIK, batasi 16 digit
            if (/^[0-9]+$/.test(value)) {
                if (value.length > 16) {
                    value = value.slice(0, 16);
                    credentialInput.value = value;
                }
                const jumlah = value.length;

                if (jumlah === 0) {
                    credentialFeedback.textContent = '';
                    credentialInput.classList.remove('is-invalid');
                } else if (jumlah < 16) {
                    credentialFeedback.innerHTML = `<span style="color:#dc3545">NIK kurang ${16 - jumlah} digit lagi (${jumlah}/16)</span>`;
                    credentialInput.classList.add('is-invalid');
                } else {
                    credentialFeedback.innerHTML = `<span style="color:#1a6b3a">✓ Format NIK valid (16 digit)</span>`;
                    credentialInput.classList.remove('is-invalid');
                }
                return;
            }

            // Kalau bukan angka murni → dianggap sedang mengetik email
            if (value.length === 0) {
                credentialFeedback.textContent = '';
                credentialInput.classList.remove('is-invalid');
            } else if (emailPattern.test(value)) {
                credentialFeedback.innerHTML = `<span style="color:#1a6b3a">✓ Format email valid</span>`;
                credentialInput.classList.remove('is-invalid');
            } else {
                credentialFeedback.innerHTML = `<span style="color:#6c757d">Masukkan 16 digit NIK, atau format email yang benar</span>`;
                credentialInput.classList.remove('is-invalid');
            }
        }
        credentialInput.addEventListener('input', validasiCredential);
    </script>
</body>

</html>
<?php /**PATH D:\coding\sditnurulummah\resources\views\auth\login.blade.php ENDPATH**/ ?>