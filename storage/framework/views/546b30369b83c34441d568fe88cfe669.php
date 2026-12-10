<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — PPDB SD IT NURUL UMMAH TIGO JANGKO</title>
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

        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 600px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
        }

        /* ── Panel kiri ── */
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

        /* Steps pendaftaran di panel kiri */
        .step-list {
            width: 100%;
            max-width: 200px;
            text-align: left;
            position: relative;
            z-index: 1;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
            font-size: .78rem;
            color: rgba(255, 255, 255, .75);
        }

        .step-item:last-child {
            margin-bottom: 0;
        }

        .step-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .65rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            margin-top: 1px;
        }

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
            margin-top: 16px;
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
                opacity: 1
            }

            50% {
                opacity: .3
            }
        }

        /* ── Panel kanan (form register) ── */
        .auth-right {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px 40px;
            overflow-y: auto;
        }

        .form-heading {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0f1f3d;
            margin-bottom: 4px;
        }

        .form-subheading {
            font-size: .82rem;
            color: #6c757d;
            margin-bottom: 22px;
        }

        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .form-control {
            height: 42px;
            border: 1.5px solid #e0e8f0;
            border-radius: 10px;
            font-size: .85rem;
            padding: 0 14px;
            transition: border-color .2s, box-shadow .2s;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: #1a6b3a;
            box-shadow: 0 0 0 3px rgba(26, 82, 118, .1);
            background: #fff;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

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

        .auth-footer-link {
            text-align: center;
            font-size: .82rem;
            color: #6c757d;
            margin-top: 16px;
        }

        .auth-footer-link a {
            color: #1a6b3a;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-link a:hover {
            text-decoration: underline;
        }

        /* Section label dalam form */
        .form-section-label {
            font-size: .72rem;
            font-weight: 700;
            color: #1a6b3a;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e8ecf0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .alert-auth {
            background: #fff5f5;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .82rem;
            color: #b91c1c;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        @media (max-width: 640px) {
            .auth-left {
                display: none;
            }

            .auth-wrapper {
                max-width: 420px;
                border-radius: 16px;
            }

            .auth-right {
                padding: 28px 20px;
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
                <span>Alur Pendaftaran</span>
            </div>

            
            <div class="step-list">
                <div class="step-item">
                    <div class="step-dot">1</div>
                    <span>Buat akun (NIK) &amp; login</span>
                </div>
                <div class="step-item">
                    <div class="step-dot">2</div>
                    <span>Isi formulir pendaftaran</span>
                </div>
                <div class="step-item">
                    <div class="step-dot">3</div>
                    <span>Bayar &amp; Gabung WA Umum</span>
                </div>
                <div class="step-item">
                    <div class="step-dot">4</div>
                    <span>Tunggu pengumuman hasil</span>
                </div>
                <div class="step-item">
                    <div class="step-dot">7</div>
                    <span>Daftar ulang &amp; WA Jenjang</span>
                </div>
            </div>

            <div class="spmb-badge">
                <span class="dot"></span>
                PPDB <?php echo e(date('Y')); ?>/<?php echo e(date('Y') + 1); ?> Dibuka
            </div>
        </div>

        
        <div class="auth-right">

            <div class="form-heading">Buat Akun Baru</div>
            <div class="form-subheading">
                Daftarkan akun orang tua/wali untuk memulai pendaftaran
            </div>

            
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

            <form method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                
                <div class="form-section-label">
                    Data Akun
                </div>

                <div class="grid grid-cols-1 gap-3 mb-3 md:grid-cols-12">
                    <div class="md:col-span-12">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="name">
                            Nama Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                            class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name')); ?>"
                            placeholder="Nama orang tua / wali" autocomplete="name" autofocus required>
                        <?php $__errorArgs = ['name'];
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

                    
                    <div class="mb-3 md:col-span-12">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="nik">NIK Pendaftar (16 Digit)</label>
                        <input type="text" id="nik" name="nik"
                            class="form-control <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('nik')); ?>" placeholder="Masukkan 16 digit NIK"
                            inputmode="numeric" maxlength="16" autocomplete="off" required>

                        <div id="nikFeedback" style="font-size:.76rem;margin-top:4px"></div>

                        
                        <?php $__errorArgs = ['nik'];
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

                    <div class="md:col-span-7">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="email">
                            Email <span class="text-rose-600">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                            class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email')); ?>"
                            placeholder="contoh@email.com" autocomplete="email"
                            data-lpignore="true" data-1p-ignore data-bwignore="true" data-form-type="other" required>
                        <?php $__errorArgs = ['email'];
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

                    <div class="md:col-span-5">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="no_hp">
                            No. HP / WA <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="no_hp" name="no_hp"
                            class="form-control <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('no_hp')); ?>"
                            placeholder="08xxxxxxxxxx" inputmode="numeric" maxlength="13" autocomplete="off" required>
                        <div id="noHpFeedback" style="font-size:.76rem;margin-top:4px"></div>
                        <?php $__errorArgs = ['no_hp'];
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

                    <div class="md:col-span-6">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="password">
                            Password <span class="text-rose-600">*</span>
                        </label>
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
                                placeholder="Min. 8 karakter" autocomplete="new-password" required>
                            <button type="button" class="toggle-password" aria-label="Tampilkan password" onclick="togglePwd('password', this)">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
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

                    <div class="md:col-span-6">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="password_confirmation">
                            Konfirmasi Password <span class="text-rose-600">*</span>
                        </label>
                        <div class="input-password-wrap">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Ulangi password" autocomplete="new-password"
                                required>
                            <button type="button" class="toggle-password"
                                aria-label="Tampilkan password"
                                onclick="togglePwd('password_confirmation', this)">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                
                <button type="submit" class="btn-auth">
                    Buat Akun & Mulai Daftar
                </button>

            </form>

            <div class="auth-footer-link">
                Sudah punya akun?
                <a href="<?php echo e(route('login')); ?>">Masuk di sini</a>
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

        // ── Validasi realtime: NIK harus tepat 16 digit angka ──
        const nikInput = document.getElementById('nik');
        const nikFeedback = document.getElementById('nikFeedback');

        function validasiNik() {
            // Buang karakter selain angka, batasi 16 digit
            nikInput.value = nikInput.value.replace(/\D/g, '').slice(0, 16);
            const jumlah = nikInput.value.length;

            if (jumlah === 0) {
                nikFeedback.textContent = '';
                nikInput.classList.remove('is-invalid');
            } else if (jumlah < 16) {
                nikFeedback.innerHTML = `<span style="color:#dc3545">Kurang ${16 - jumlah} digit lagi (${jumlah}/16)</span>`;
                nikInput.classList.add('is-invalid');
            } else {
                nikFeedback.innerHTML = `<span style="color:#1a6b3a">✓ 16 digit terpenuhi</span>`;
                nikInput.classList.remove('is-invalid');
            }
        }
        nikInput.addEventListener('input', validasiNik);

        // ── Validasi realtime: No. HP harus 10–13 digit angka ──
        const noHpInput = document.getElementById('no_hp');
        const noHpFeedback = document.getElementById('noHpFeedback');

        function validasiNoHp() {
            noHpInput.value = noHpInput.value.replace(/\D/g, '').slice(0, 13);
            const jumlah = noHpInput.value.length;

            if (jumlah === 0) {
                noHpFeedback.textContent = '';
                noHpInput.classList.remove('is-invalid');
            } else if (jumlah < 10) {
                noHpFeedback.innerHTML = `<span style="color:#dc3545">Minimal 10 digit (saat ini ${jumlah} digit)</span>`;
                noHpInput.classList.add('is-invalid');
            } else {
                noHpFeedback.innerHTML = `<span style="color:#1a6b3a">✓ ${jumlah} digit — valid</span>`;
                noHpInput.classList.remove('is-invalid');
            }
        }
        noHpInput.addEventListener('input', validasiNoHp);
    </script>
</body>

</html>
<?php /**PATH D:\coding\sditnurulummah\resources\views\auth\register.blade.php ENDPATH**/ ?>