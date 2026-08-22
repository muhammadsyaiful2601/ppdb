<?php $__env->startSection('title', $mode === 'edit' ? 'Edit Formulir' : 'Formulir Pendaftaran'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* ── Tab Nav ── */
.tab-nav-wrap {
    background: #f0f4f8;
    border-bottom: 1px solid #dde6ef;
    display: flex;
}
.tab-nav-btn {
    flex: 1;
    padding: 14px 10px;
    border: none;
    background: transparent;
    cursor: pointer;
    font-family: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    border-bottom: 2px solid transparent;
    transition: all .15s;
    color: #6c757d;
    font-size: 13px;
    font-weight: 500;
}
.tab-nav-btn:hover:not(.active) {
    background: #e8ecf0;
    color: #495057;
}
.tab-nav-btn.active {
    background: #fff;
    color: #1a6b3a;
    border-bottom-color: #1a6b3a;
}
.tab-nav-btn.done {
    color: #148f77;
}
.tab-step-circle {
    width: 24px; height: 24px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    flex-shrink: 0;
}
.tab-step-circle.pending { background: #dee2e6; color: #6c757d; }
.tab-step-circle.active  { background: #1a6b3a; color: #fff; }
.tab-step-circle.done    { background: #148f77; color: #fff; }

/* ── Tab body ── */
.tab-pane { display: none; padding: 28px; }
.tab-pane.active { display: block; }

/* ── Progress bar tipis ── */
.form-progress-bar {
    height: 4px;
    background: #e0e8f0;
    overflow: hidden;
}
.form-progress-fill {
    height: 4px;
    background: #1a6b3a;
    transition: width .35s ease;
}

/* ── Section label dalam tab ── */
.tab-section-label {
    font-size: .8rem;
    font-weight: 700;
    color: #1a6b3a;
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e8ecf0;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ── Jenjang cards ── */
.jenjang-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin-bottom: 24px; }
.jenjang-card-opt {
    border: 2px solid #e0e8f0;
    border-radius: 12px;
    padding: 16px 10px;
    text-align: center;
    cursor: pointer;
    transition: all .15s;
    background: #fff;
}
.jenjang-card-opt:hover { border-color: #1a6b3a; background: #f5f9fd; }
.jenjang-card-opt.selected { border-color: #1a6b3a; background: #eaf3fb; }
.jenjang-card-opt .j-icon  { font-size: 1.8rem; margin-bottom: 6px; }
.jenjang-card-opt .j-name  { font-size: .9rem; font-weight: 700; margin-bottom: 2px; }
.jenjang-card-opt .j-sub   { font-size: .75rem; color: #6c757d; }

/* ── Upload box ── */
.upload-doc-box {
    border: 2px dashed #c8d8e8;
    border-radius: 10px;
    background: #f8fafc;
    padding: 18px 14px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    position: relative;
    overflow: hidden;
}
.upload-doc-box:hover, .upload-doc-box.drag-over {
    border-color: #1a6b3a;
    background: #eaf3fb;
}
.upload-doc-box.has-file {
    border-color: #148f77;
    border-style: solid;
    background: #f0faf5;
}
.upload-doc-box.locked {
    border-color: #b7e1cf;
    border-style: solid;
    background: #f0faf5;
    cursor: default;
}
.upload-doc-box input[type="file"] {
    position: absolute; inset: 0;
    opacity: 0; cursor: pointer;
    width: 100%; height: 100%;
}
.upload-doc-box.locked input[type="file"] { display: none; }
.upload-doc-box .ub-icon  { font-size: 1.6rem; color: #1a6b3a; margin-bottom: 6px; }
.upload-doc-box .ub-title { font-size: .82rem; font-weight: 600; color: #1a6b3a; margin-bottom: 2px; }
.upload-doc-box .ub-hint  { font-size: .72rem; color: #6c757d; }

/* ── File preview chip ── */
.file-chip {
    display: flex; align-items: center; gap: 8px;
    background: #e8f8f5; border-radius: 8px; padding: 8px 10px;
}
.file-chip .fc-icon  { font-size: 1.1rem; color: #148f77; flex-shrink: 0; }
.file-chip .fc-name  { font-size: .8rem; font-weight: 600; color: #0a6640; flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.file-chip .fc-size  { font-size: .72rem; color: #6c757d; flex-shrink: 0; }
.file-chip .fc-rm    { background: none; border: none; color: #e74c3c; cursor: pointer; padding: 0 2px; flex-shrink: 0; font-size: 1rem; line-height: 1; }

/* ── Dokumen status lama ── */
.dok-status-row {
    display: flex; align-items: center; gap: 8px;
    padding: 7px 10px; border-radius: 8px;
    font-size: .8rem; margin-bottom: 6px;
}
.dok-status-row.diterima  { background: #d5f5e3; color: #0a6640; }
.dok-status-row.menunggu  { background: #fef9e7; color: #7c5700; }
.dok-status-row.ditolak   { background: #fadbd8; color: #a93226; }

/* ── Badge wajib/opsional ── */
.badge-wajib   { font-size: .68rem; background: #eaf3fb; color: #0C447C; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
.badge-opsional { font-size: .68rem; background: #f0f0f0; color: #6c757d; padding: 2px 8px; border-radius: 10px; }

/* ── Progress berkas ── */
.doc-progress-card {
    background: #f8fafc; border: 1px solid #e0e8f0;
    border-radius: 10px; padding: 14px 16px;
    display: flex; align-items: center; gap: 16px;
    margin-bottom: 20px;
}
.doc-progress-bar-wrap { flex: 1; }
.doc-progress-bar-outer { height: 8px; background: #e0e8f0; border-radius: 4px; overflow: hidden; margin: 6px 0 4px; }
.doc-progress-bar-fill  { height: 8px; border-radius: 4px; transition: width .4s, background .4s; }

/* ── Tab footer ── */
.tab-footer-nav {
    background: #f8fafc;
    border-top: 1px solid #e0e8f0;
    padding: 14px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.tab-footer-nav .step-info { font-size: .82rem; color: #6c757d; }

/* ── Upload grid ── */
.upload-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media(max-width: 640px) {
    .upload-grid { grid-template-columns: 1fr; }
    .jenjang-grid { grid-template-columns: 1fr; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>
            <?php echo e($mode === 'edit' ? 'Edit Formulir & Berkas' : 'Formulir Pendaftaran Baru'); ?>

        </h5>
        <?php if($pendaftaran): ?>
        <small class="text-muted">
            <?php echo e($pendaftaran->jenjang); ?> — #<?php echo e($pendaftaran->nomor_pendaftaran); ?>

        </small>
        <?php else: ?>
        <small class="text-muted">Isi data siswa, orang tua, dan upload berkas</small>
        <?php endif; ?>
    </div>
    <a href="<?php echo e(route('user.pendaftaran.index')); ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>



<form action="<?php echo e($mode === 'edit'
        ? route('user.pendaftaran.update', $pendaftaran)
        : route('user.pendaftaran.store')); ?>"
      method="POST"
      enctype="multipart/form-data"
      id="mainForm">
<?php echo csrf_field(); ?>
<?php if($mode === 'edit'): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

<div class="card" style="border-radius:14px;border:0.5px solid #dde6ef;overflow:hidden">

    
    <div class="form-progress-bar">
        <div class="form-progress-fill" id="progressFill" style="width:33%"></div>
    </div>

    
    <div class="tab-nav-wrap">
        <button type="button" class="tab-nav-btn active" id="tabn-0" onclick="goTab(0)">
            <div class="tab-step-circle active" id="circle-0">1</div>
            <span>Data Siswa</span>
        </button>
        <button type="button" class="tab-nav-btn" id="tabn-1" onclick="goTab(1)">
            <div class="tab-step-circle pending" id="circle-1">2</div>
            <span>Data Orang Tua</span>
        </button>
        <button type="button" class="tab-nav-btn" id="tabn-2" onclick="goTab(2)">
            <div class="tab-step-circle pending" id="circle-2">3</div>
            <span>Upload Berkas</span>
        </button>
    </div>

    
    <div class="tab-pane active" id="tab-0">

        
        <?php if($mode === 'create'): ?>
        <div class="tab-section-label">
            <i class="bi bi-mortarboard-fill"></i> Pilih Jenjang Pendidikan
        </div>
        <div class="jenjang-grid">
            <?php $__currentLoopData = $jenjangAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $cfg = [
                    'SDIT'  => ['icon'=>'📚','color'=>'#1a6b3a','sub'=>'Usia 6–12 tahun'],
                ][$j] ?? ['icon'=>'🏫','color'=>'#555','sub'=>''];
            ?>
            <div class="jenjang-card-opt <?php echo e(old('jenjang') === $j ? 'selected' : ''); ?>"
                 onclick="pilihJenjang('<?php echo e($j); ?>', this)">
                <div class="j-icon"><?php echo e($cfg['icon']); ?></div>
                <div class="j-name" style="color:<?php echo e($cfg['color']); ?>"><?php echo e($j); ?></div>
                <div class="j-sub"><?php echo e($cfg['sub']); ?></div>
                <input type="radio" name="jenjang" value="<?php echo e($j); ?>" class="d-none jenjang-radio"
                       <?php echo e(old('jenjang') === $j ? 'checked' : ''); ?>>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__errorArgs = ['jenjang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="text-danger small mb-3"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <?php endif; ?>

        <div class="tab-section-label mt-2">
            <i class="bi bi-person-fill"></i> Data Calon Siswa
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                <input type="text" name="nama_siswa"
                       class="form-control <?php $__errorArgs = ['nama_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('nama_siswa', $pendaftaran?->nama_siswa)); ?>"
                       placeholder="Sesuai akta kelahiran" required>
                <?php $__errorArgs = ['nama_siswa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">Pilih...</option>
                    <option value="L" <?php echo e(old('jenis_kelamin', $pendaftaran?->jenis_kelamin) === 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="P" <?php echo e(old('jenis_kelamin', $pendaftaran?->jenis_kelamin) === 'P' ? 'selected' : ''); ?>>Perempuan</option>
                </select>
                <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir"
                       class="form-control <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('tanggal_lahir', $pendaftaran?->tanggal_lahir?->format('Y-m-d'))); ?>" required>
                <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir"
                       class="form-control <?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('tempat_lahir', $pendaftaran?->tempat_lahir)); ?>" required>
                <?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Agama</label>
                <input type="text" name="agama" class="form-control"
                       value="<?php echo e(old('agama', $pendaftaran?->agama ?? 'Islam')); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">
                    Asal Sekolah
                    <small class="text-muted">(opsional)</small>
                </label>
                <input type="text" name="asal_sekolah" class="form-control"
                       value="<?php echo e(old('asal_sekolah', $pendaftaran?->asal_sekolah)); ?>"
                       placeholder="Kosongkan jika belum sekolah">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="alamat" rows="2"
                          class="form-control <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('alamat', $pendaftaran?->alamat)); ?></textarea>
                <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>

    
    <div class="tab-pane" id="tab-1">
        <div class="tab-section-label">
            <i class="bi bi-people-fill"></i> Data Orang Tua / Wali
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                <input type="text" name="nama_ayah"
                       class="form-control <?php $__errorArgs = ['nama_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('nama_ayah', $pendaftaran?->nama_ayah)); ?>" required>
                <?php $__errorArgs = ['nama_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                <input type="text" name="nama_ibu"
                       class="form-control <?php $__errorArgs = ['nama_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('nama_ibu', $pendaftaran?->nama_ibu)); ?>" required>
                <?php $__errorArgs = ['nama_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text" style="font-size:.82rem;background:#f0f4f8">+62</span>
                    <input type="text" name="no_hp_ortu"
                           class="form-control <?php $__errorArgs = ['no_hp_ortu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('no_hp_ortu', $pendaftaran?->no_hp_ortu)); ?>"
                           placeholder="81234567890" required>
                </div>
                <?php $__errorArgs = ['no_hp_ortu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ayah</label>
                <input type="text" name="pekerjaan_ayah" class="form-control"
                       value="<?php echo e(old('pekerjaan_ayah', $pendaftaran?->pekerjaan_ayah)); ?>"
                       placeholder="Wiraswasta, PNS, dll.">
            </div>
            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ibu</label>
                <input type="text" name="pekerjaan_ibu" class="form-control"
                       value="<?php echo e(old('pekerjaan_ibu', $pendaftaran?->pekerjaan_ibu)); ?>"
                       placeholder="IRT, Guru, dll.">
            </div>
            <div class="col-12">
                <label class="form-label">
                    Alamat Orang Tua
                    <small class="text-muted">(opsional, jika berbeda dengan alamat siswa)</small>
                </label>
                <textarea name="alamat_ortu" rows="2" class="form-control"><?php echo e(old('alamat_ortu', $pendaftaran?->alamat_ortu)); ?></textarea>
            </div>
        </div>
    </div>

    
    <div class="tab-pane" id="tab-2">
        <div class="tab-section-label">
            <i class="bi bi-folder-fill"></i> Upload Berkas Persyaratan
            <span class="ms-1 fw-normal text-muted" style="text-transform:none;letter-spacing:0;font-size:.78rem">
                (JPG / PNG / PDF · maks. 2 MB per file)
            </span>
        </div>

        
        <?php if($mode === 'edit'): ?>
        <?php
            $jenisList    = $jenisDokumen;
            $totalWajib   = collect($jenisList)->where('opsional', false)->count();
            $sudahUpload  = $dokumenList->count();
            $sudahDiterima= $dokumenList->where('status_verifikasi','diterima')->count();
            $persen       = $totalWajib > 0 ? min(100, round($sudahUpload / $totalWajib * 100)) : 0;
        ?>
        <div class="doc-progress-card">
            <div class="doc-progress-bar-wrap">
                <div style="font-size:.82rem;font-weight:600;color:#1a6b3a">
                    Kelengkapan Berkas — <?php echo e($pendaftaran->jenjang); ?>

                </div>
                <div class="doc-progress-bar-outer">
                    <div class="doc-progress-bar-fill"
                         style="width:<?php echo e($persen); ?>%;
                                background:<?php echo e($persen >= 100 ? '#148f77' : '#1a6b3a'); ?>">
                    </div>
                </div>
                <div style="font-size:.73rem;color:#6c757d">
                    <?php echo e($sudahUpload); ?>/<?php echo e($totalWajib); ?> berkas wajib diunggah
                    <?php if($sudahDiterima > 0): ?> · <?php echo e($sudahDiterima); ?> diterima admin <?php endif; ?>
                </div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:1.4rem;font-weight:600;
                    color:<?php echo e($persen >= 100 ? '#148f77' : ($persen > 0 ? '#e67e22' : '#6c757d')); ?>">
                    <?php echo e($persen); ?>%
                </div>
                <div style="font-size:.72rem;color:#6c757d">lengkap</div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if($mode === 'create'): ?>
        <div class="alert alert-info py-2 mb-3" style="font-size:.82rem;border-radius:8px">
            <i class="bi bi-info-circle me-1"></i>
            Upload berkas sekarang <strong>opsional</strong> — Anda bisa melengkapinya nanti lewat menu
            <strong>Edit Formulir & Berkas</strong>. Namun formulir tidak bisa dikirim sebelum berkas wajib lengkap.
        </div>

        
        <div id="hintPilihJenjang" class="text-center py-5" style="color:#6c757d;font-size:.88rem">
            <i class="bi bi-arrow-up-circle" style="font-size:2rem;display:block;margin-bottom:10px;color:#b0bec5"></i>
            Kembali ke tab <strong>Data Siswa</strong> dan pilih jenjang terlebih dahulu
        </div>
        <?php endif; ?>

        
        <div class="upload-grid" id="uploadGrid"
             style="<?php echo e($mode === 'create' ? 'display:none' : ''); ?>">

            <?php
                // Mode edit: gunakan $jenisDokumen dari controller
                // Mode create: render semua, filter via JS berdasarkan jenjang
                $semuaDokumen = $mode === 'edit'
                    ? $jenisDokumen
                    : \App\Models\DokumenPendaftaran::daftarJenis();
            ?>

            <?php $__currentLoopData = $semuaDokumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenisKey => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $dokAda       = $dokumenList[$jenisKey] ?? null;
                $statusVerif  = $dokAda?->status_verifikasi ?? null;
                $sudahDiterima = $statusVerif === 'diterima';
            ?>

            <div class="dokumen-upload-item"
                 data-jenjang="<?php echo e(implode(',', $info['jenjang'])); ?>"
                 <?php echo e($mode === 'create' ? 'style=display:none' : ''); ?>>

                
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0" style="font-size:.85rem;font-weight:600">
                        <i class="bi bi-<?php echo e($info['icon'] ?? 'file-earmark'); ?> me-1" style="color:#1a6b3a"></i>
                        <?php echo e($info['label']); ?>

                    </label>
                    <?php if($info['opsional']): ?>
                        <span class="badge-opsional">Opsional</span>
                    <?php else: ?>
                        <span class="badge-wajib">Wajib</span>
                    <?php endif; ?>
                </div>
                <div style="font-size:.72rem;color:#6c757d;margin-bottom:8px"><?php echo e($info['info']); ?></div>

                
                <?php if($dokAda && $statusVerif): ?>
                <div class="dok-status-row <?php echo e($statusVerif); ?>">
                    <i class="bi bi-<?php echo e($sudahDiterima ? 'check-circle-fill' : ($statusVerif === 'ditolak' ? 'x-circle-fill' : 'hourglass-split')); ?>"
                       style="font-size:.95rem;flex-shrink:0"></i>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?php echo e($dokAda->nama_file_asli); ?>

                        </div>
                        <div style="font-size:.72rem;opacity:.75">
                            <?php echo e($dokAda->ukuranFormat()); ?> ·
                            <?php if($sudahDiterima): ?> Diterima admin ✓
                            <?php elseif($statusVerif === 'ditolak'): ?> Ditolak: <?php echo e($dokAda->keterangan ?? '-'); ?>

                            <?php else: ?> Menunggu verifikasi admin
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if(!$sudahDiterima): ?>
                    <a href="<?php echo e($dokAda->urlFile()); ?>" target="_blank"
                       style="font-size:.8rem;color:inherit;flex-shrink:0">
                        <i class="bi bi-eye"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <?php if($sudahDiterima): ?>
                
                <div class="upload-doc-box locked">
                    <div class="ub-icon"><i class="bi bi-shield-check" style="color:#148f77"></i></div>
                    <div class="ub-title" style="color:#148f77">Sudah Diverifikasi</div>
                    <div class="ub-hint">Tidak dapat diganti</div>
                </div>
                <?php else: ?>
                
                <div class="upload-doc-box <?php echo e($dokAda ? 'has-file' : ''); ?>"
                     id="box-<?php echo e($jenisKey); ?>"
                     ondragover="event.preventDefault();this.classList.add('drag-over')"
                     ondragleave="this.classList.remove('drag-over')"
                     ondrop="handleDrop(event,'<?php echo e($jenisKey); ?>')">

                    <input type="file"
                           name="dokumen[<?php echo e($jenisKey); ?>]"
                           id="file-<?php echo e($jenisKey); ?>"
                           accept=".jpg,.jpeg,.png,.pdf"
                           onchange="previewFile(this,'<?php echo e($jenisKey); ?>')">

                    
                    <div id="placeholder-<?php echo e($jenisKey); ?>"
                         style="<?php echo e($dokAda ? 'display:none' : ''); ?>">
                        <div class="ub-icon"><i class="bi bi-cloud-upload"></i></div>
                        <div class="ub-title">Klik atau seret file ke sini</div>
                        <div class="ub-hint">JPG · PNG · PDF · Maks 2MB</div>
                    </div>

                    
                    <div id="preview-<?php echo e($jenisKey); ?>"
                         style="<?php echo e($dokAda ? '' : 'display:none'); ?>">
                        <div class="file-chip">
                            <i class="bi bi-file-earmark-check fc-icon"></i>
                            <span class="fc-name" id="fname-<?php echo e($jenisKey); ?>">
                                <?php echo e($dokAda?->nama_file_asli ?? ''); ?>

                            </span>
                            <span class="fc-size" id="fsize-<?php echo e($jenisKey); ?>">
                                <?php echo e($dokAda?->ukuranFormat() ?? ''); ?>

                            </span>
                            <button type="button" class="fc-rm"
                                    onclick="hapusFile('<?php echo e($jenisKey); ?>')">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                        <?php if($dokAda): ?>
                        <div style="font-size:.72rem;color:#6c757d;margin-top:4px">
                            Klik untuk ganti file
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
                <?php endif; ?>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    </div>

    
    <div class="tab-footer-nav">
        <div class="step-info" id="stepInfo">Langkah 1 dari 3</div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                    id="btnPrev" onclick="prevTab()" style="display:none">
                <i class="bi bi-arrow-left me-1"></i> Sebelumnya
            </button>
            <button type="button" class="btn btn-sm px-3"
                    id="btnNext" onclick="nextTab()"
                    style="background:#1a6b3a;color:#fff;border:none">
                Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
            </button>
            <?php if($mode === 'edit'): ?>
            <a href="<?php echo e(route('user.pendaftaran.preview', $pendaftaran)); ?>"
               id="btnPreviewSubmit"
               class="btn btn-success btn-sm px-3"
               style="display:none">
                <i class="bi bi-eye me-1"></i>
                Preview & Kirim
            </a>
            <?php endif; ?>
            <button type="submit" id="btnSimpan"
                    class="btn btn-success btn-sm px-3" style="display:none">
                <i class="bi bi-save me-1"></i>
                <?php echo e($mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Formulir'); ?>

            </button>
        </div>
    </div>

</div>
</form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ══════════════════════════════════════════════
// STATE
// ══════════════════════════════════════════════
let currentTab = 0;
const totalTabs = 3;
// Jenjang yang dipilih (mode create)
let selectedJenjang = '<?php echo e(old("jenjang", $pendaftaran?->jenjang ?? "")); ?>';

// ══════════════════════════════════════════════
// TAB NAVIGATION
// ══════════════════════════════════════════════
function goTab(idx) {
    // Validasi tab 1 sebelum pindah ke tab 2 atau 3
    if (idx > 0 && !validateTab0()) return;
    if (idx > 1 && !validateTab1()) return;

    // Sembunyikan semua tab
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-nav-btn').forEach(b => b.classList.remove('active', 'done'));

    // Tampilkan tab yang dipilih
    document.getElementById('tab-' + idx).classList.add('active');
    document.getElementById('tabn-' + idx).classList.add('active');

    // Update circle status
    for (let i = 0; i < totalTabs; i++) {
        const circle = document.getElementById('circle-' + i);
        const navBtn = document.getElementById('tabn-' + i);
        if (i < idx) {
            circle.className = 'tab-step-circle done';
            circle.innerHTML = '<i class="bi bi-check" style="font-size:.7rem"></i>';
            navBtn.classList.add('done');
        } else if (i === idx) {
            circle.className = 'tab-step-circle active';
            circle.textContent = i + 1;
        } else {
            circle.className = 'tab-step-circle pending';
            circle.textContent = i + 1;
        }
    }

    // Progress bar
    const persen = ((idx + 1) / totalTabs * 100).toFixed(0);
    document.getElementById('progressFill').style.width = persen + '%';

    // Footer tombol
    document.getElementById('stepInfo').textContent = 'Langkah ' + (idx+1) + ' dari ' + totalTabs;
    document.getElementById('btnPrev').style.display   = idx === 0 ? 'none' : '';
    document.getElementById('btnNext').style.display   = idx === totalTabs - 1 ? 'none' : '';
    document.getElementById('btnSimpan').style.display = idx === totalTabs - 1 ? '<?php echo e($mode === 'edit' ? 'none' : ''); ?>' : 'none';
    <?php if($mode === 'edit'): ?>
    const btnPreview = document.getElementById('btnPreviewSubmit');
    if (btnPreview) {
        btnPreview.style.display = idx === totalTabs - 1 ? '' : 'none';
    }
    <?php endif; ?>

    currentTab = idx;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextTab() { goTab(currentTab + 1); }
function prevTab() { goTab(currentTab - 1); }

// ══════════════════════════════════════════════
// VALIDASI PER TAB
// ══════════════════════════════════════════════
function validateTab0() {
    // Cek jenjang dipilih (mode create)
    <?php if($mode === 'create'): ?>
    if (!selectedJenjang) {
        alert('Pilih jenjang pendidikan terlebih dahulu.');
        return false;
    }
    <?php endif; ?>

    // Cek field wajib Tab 1
    const required = ['nama_siswa','tanggal_lahir','jenis_kelamin','tempat_lahir','alamat'];
    let valid = true;
    required.forEach(name => {
        const el = document.querySelector('[name="' + name + '"]');
        if (el && !el.value.trim()) {
            el.classList.add('is-invalid');
            valid = false;
        } else if (el) {
            el.classList.remove('is-invalid');
        }
    });
    if (!valid) {
        alert('Lengkapi semua field bertanda * di tab Data Siswa.');
        return false;
    }
    return true;
}

function validateTab1() {
    const required = ['nama_ayah','nama_ibu','no_hp_ortu'];
    let valid = true;
    required.forEach(name => {
        const el = document.querySelector('[name="' + name + '"]');
        if (el && !el.value.trim()) {
            el.classList.add('is-invalid');
            valid = false;
        } else if (el) {
            el.classList.remove('is-invalid');
        }
    });
    if (!valid) {
        alert('Lengkapi semua field bertanda * di tab Data Orang Tua.');
        return false;
    }
    return true;
}

// ══════════════════════════════════════════════
// PILIH JENJANG (mode create)
// ══════════════════════════════════════════════
function pilihJenjang(jenjang, el) {
    // Update state
    selectedJenjang = jenjang;

    // Update visual kartu
    document.querySelectorAll('.jenjang-card-opt').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    // Set nilai radio
    document.querySelectorAll('.jenjang-radio').forEach(r => r.checked = r.value === jenjang);

    // Tampilkan dokumen sesuai jenjang
    filterDokumenByJenjang(jenjang);
}

function filterDokumenByJenjang(jenjang) {
    const hint  = document.getElementById('hintPilihJenjang');
    const grid  = document.getElementById('uploadGrid');

    if (!jenjang) {
        if (hint) hint.style.display = '';
        if (grid) grid.style.display = 'none';
        return;
    }

    if (hint) hint.style.display = 'none';
    if (grid) grid.style.display = '';

    document.querySelectorAll('.dokumen-upload-item').forEach(item => {
        const jenjangList = item.dataset.jenjang.split(',');
        item.style.display = jenjangList.includes(jenjang) ? '' : 'none';
    });
}

// ══════════════════════════════════════════════
// UPLOAD FILE
// ══════════════════════════════════════════════
function previewFile(input, key) {
    const file = input.files[0];
    if (!file) return;

    // Validasi ukuran 2MB
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 2MB.\nUkuran file Anda: ' + formatBytes(file.size));
        input.value = '';
        return;
    }

    // Sembunyikan placeholder, tampilkan preview
    document.getElementById('placeholder-' + key).style.display = 'none';
    const preview = document.getElementById('preview-' + key);
    preview.style.display = '';
    document.getElementById('fname-' + key).textContent = file.name;
    document.getElementById('fsize-' + key).textContent = formatBytes(file.size);

    // Ubah tampilan box
    const box = document.getElementById('box-' + key);
    box.classList.add('has-file');
    box.style.borderColor = '#148f77';
    box.style.background  = '#f0faf5';
}

function hapusFile(key) {
    const input = document.getElementById('file-' + key);
    if (input) input.value = '';

    document.getElementById('placeholder-' + key).style.display = '';
    document.getElementById('preview-' + key).style.display = 'none';

    const box = document.getElementById('box-' + key);
    box.classList.remove('has-file');
    box.style.borderColor = '';
    box.style.background  = '';
}

function handleDrop(event, key) {
    event.preventDefault();
    const box   = event.currentTarget;
    box.classList.remove('drag-over');

    const file  = event.dataTransfer.files[0];
    const input = document.getElementById('file-' + key);
    if (!file || !input) return;

    // Inject file ke input
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    previewFile(input, key);
}

function formatBytes(bytes) {
    if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
    return Math.round(bytes / 1024) + ' KB';
}

// ══════════════════════════════════════════════
// SUBMIT: Loading spinner
// ══════════════════════════════════════════════
document.getElementById('mainForm').addEventListener('submit', function(e) {
    // Validasi tab 1 & 2 sebelum submit
    if (!validateTab0() || !validateTab1()) {
        e.preventDefault();
        return;
    }
    const btn = document.getElementById('btnSimpan');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';
});

// ══════════════════════════════════════════════
// INIT
// ══════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    // Mode create: filter berkas jika jenjang sudah dipilih (dari old())
    <?php if($mode === 'create'): ?>
    if (selectedJenjang) {
        filterDokumenByJenjang(selectedJenjang);
        // Highlight kartu jenjang
        document.querySelectorAll('.jenjang-card-opt').forEach(c => {
            const radio = c.querySelector('.jenjang-radio');
            if (radio && radio.value === selectedJenjang) c.classList.add('selected');
        });
    }
    <?php endif; ?>

    // Jika ada error validasi dari server, buka tab yang error
    <?php if($errors->has('jenjang') || $errors->has('nama_siswa') || $errors->has('tanggal_lahir') || $errors->has('jenis_kelamin') || $errors->has('tempat_lahir') || $errors->has('alamat')): ?>
        goTab(0);
    <?php elseif($errors->has('nama_ayah') || $errors->has('nama_ibu') || $errors->has('no_hp_ortu')): ?>
        goTab(1);
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\yt\sdit-nurul-ummah_tigo-jangko\resources\views/user/pendaftaran/form.blade.php ENDPATH**/ ?>