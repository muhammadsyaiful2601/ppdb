
<?php $__env->startSection('title', 'Kelola Landing Page'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .section-card { border: 0.5px solid #e0e8f0; border-radius: 14px; margin-bottom: 1.5rem; overflow: hidden; }
    .section-card .section-header { background: #f8fafc; border-bottom: 0.5px solid #e0e8f0; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
    .section-card .section-header h6 { margin: 0; font-size: .95rem; font-weight: 600; color: ; }
    .section-card .section-body { padding: 20px; }
    .field-row { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .field-label { flex: 0 0 180px; font-size: .82rem; font-weight: 600; color: #555; }
    .field-input { flex: 1; }
    .save-indicator { font-size: .75rem; color: #148f77; display: none; }
    .save-indicator.show { display: inline; }
    .faq-item-row { background: #f8fafc; border: 0.5px solid #e0e8f0; border-radius: 10px; padding: 14px; margin-bottom: 10px; }
    .syarat-item-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
    .preview-badge { display: inline-flex; align-items: center; gap: 5px; background: #e8f4fd; color: #185FA5; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-decoration: none; }
    .preview-badge:hover { background: #d0eaf9; color: #185FA5; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0"><i class="bi bi-layout-text-window me-2"></i>Kelola Landing Page</h5>
        <small class="text-muted">Semua perubahan langsung tampil di halaman publik</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('landing')); ?>" target="_blank" class="preview-badge">
            <i class="bi bi-eye" style="font-size:14px"></i> Preview Landing Page
        </a>
    </div>
</div>



<div id="saveToast" style="position:fixed;bottom:24px;right:24px;z-index:9999;
    background:;color:#fff;padding:10px 20px;border-radius:10px;
    font-size:.85rem;display:none;box-shadow:0 4px 16px rgba(0,0,0,.15)">
    <i class="bi bi-check-circle me-1"></i> <span id="toastMsg">Tersimpan!</span>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('profil')">
        <h6>🏫 Profil Sekolah</h6>
        <i class="bi bi-chevron-down" id="arrow-profil"></i>
    </div>
    <div class="section-body" id="body-profil">
        <?php $__currentLoopData = [
            ['nama_sekolah', 'Nama Sekolah',    'text',     'SD IT NURUL UMMAHTIGO JANGKO'],
            ['singkatan',    'Singkatan Jenjang','text',     'SDIT'],
            ['slogan',       'Slogan',           'text',     'Mencetak Generasi Qurani...'],
            ['alamat',       'Alamat',           'textarea', ''],
            ['no_telp',      'No. Telepon',      'text',     ''],
            ['email',        'Email',            'email',    ''],
            ['jam_layanan',  'Jam Layanan',      'text',     'Senin–Jumat, 08.00–16.00 WIB'],
            ['wa_admin',     'No. WA Admin',     'text',     '628...'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $type, $placeholder]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $val = $konten['profil']->firstWhere('key', $key)?->value ?? ''; ?>
        <div class="field-row">
            <div class="field-label"><?php echo e($label); ?></div>
            <div class="field-input">
                <?php if($type === 'textarea'): ?>
                <textarea class="form-control form-control-sm" rows="2"
                    onchange="autoSave('profil','<?php echo e($key); ?>',this.value)"><?php echo e($val); ?></textarea>
                <?php else: ?>
                <input type="<?php echo e($type); ?>" class="form-control form-control-sm"
                    value="<?php echo e($val); ?>" placeholder="<?php echo e($placeholder); ?>"
                    onchange="autoSave('profil','<?php echo e($key); ?>',this.value)">
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('hero')">
        <h6>🎯 Hero / Banner Utama</h6>
        <i class="bi bi-chevron-down" id="arrow-hero"></i>
    </div>
    <div class="section-body" id="body-hero">
        <?php $__currentLoopData = [
            ['badge_teks',   'Badge Status SPMB', 'text', 'SPMB Tahun Ajaran... Dibuka'],
            ['judul_1',      'Judul Baris 1',     'text', 'Seleksi Penerimaan Murid Baru'],
            ['judul_2',      'Judul Baris 2 (aksen)', 'text', 'SD IT NURUL UMMAHTIGO JANGKO'],
            ['sub_judul',    'Sub Judul',         'textarea', ''],
            ['btn_daftar',   'Teks Tombol Daftar','text', 'Mulai Pendaftaran'],
            ['btn_info',     'Teks Tombol Info',  'text', 'Pelajari Alurnya'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $type, $placeholder]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $val = $konten['hero']->firstWhere('key', $key)?->value ?? ''; ?>
        <div class="field-row">
            <div class="field-label"><?php echo e($label); ?></div>
            <div class="field-input">
                <?php if($type === 'textarea'): ?>
                <textarea class="form-control form-control-sm" rows="2"
                    onchange="autoSave('hero','<?php echo e($key); ?>',this.value)"><?php echo e($val); ?></textarea>
                <?php else: ?>
                <input type="<?php echo e($type); ?>" class="form-control form-control-sm"
                    value="<?php echo e($val); ?>" placeholder="<?php echo e($placeholder); ?>"
                    onchange="autoSave('hero','<?php echo e($key); ?>',this.value)">
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div style="background:#f0f4f8;border-radius:8px;padding:12px;margin-top:8px">
            <div style="font-size:.82rem;font-weight:600;color:;margin-bottom:10px">Statistik di Hero</div>
            <div class="row g-2">
                <?php $__currentLoopData = [1,2,3,4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $angka = $konten['hero']->firstWhere('key', 'stat_'.$i.'_angka')?->value ?? '';
                    $label = $konten['hero']->firstWhere('key', 'stat_'.$i.'_label')?->value ?? '';
                ?>
                <div class="col-md-3 col-6">
                    <input type="text" class="form-control form-control-sm mb-1"
                        placeholder="Angka (mis: 500+)" value="<?php echo e($angka); ?>"
                        onchange="autoSave('hero','stat_<?php echo e($i); ?>_angka',this.value)">
                    <input type="text" class="form-control form-control-sm"
                        placeholder="Label (mis: Siswa Aktif)" value="<?php echo e($label); ?>"
                        onchange="autoSave('hero','stat_<?php echo e($i); ?>_label',this.value)">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('jenjang')">
        <h6>🎓 Kartu Jenjang Pendidikan</h6>
        <i class="bi bi-chevron-down" id="arrow-jenjang"></i>
    </div>
    <div class="section-body" id="body-jenjang">
        <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $jData = $konten['jenjang']->where('jenjang', $j);
            $getVal = fn($k) => $jData->firstWhere('key', $k)?->value ?? '';
            $urut   = $jData->first()?->urut ?? 1;
        ?>
        <div class="border rounded-3 p-3 mb-3">
            <div class="fw-semibold mb-2" style="color:;font-size:.9rem">
                <span class="badge bg-primary me-1"><?php echo e($j); ?></span>
                <?php echo e($getVal('nama_panjang') ?: $j); ?>

            </div>
            <div class="row g-2">
                <?php $__currentLoopData = [
                    ['nama',       'Nama Singkat', 'text'],
                    ['nama_panjang','Nama Panjang', 'text'],
                    ['usia',       'Usia',          'text'],
                    ['ikon',       'Ikon (emoji)',  'text'],
                    ['warna',      'Warna (hex)',   'text'],
                    ['warna_bg',   'Warna BG (hex)','text'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$fieldKey, $fieldLabel, $fieldType]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.75rem;color:#666"><?php echo e($fieldLabel); ?></label>
                    <input type="<?php echo e($fieldType); ?>" class="form-control form-control-sm"
                        value="<?php echo e($getVal($fieldKey)); ?>"
                        onchange="autoSaveJenjang('<?php echo e($j); ?>','<?php echo e($fieldKey); ?>',this.value,<?php echo e($urut); ?>)">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12">
                    <label class="form-label" style="font-size:.75rem;color:#666">Deskripsi</label>
                    <textarea class="form-control form-control-sm" rows="2"
                        onchange="autoSaveJenjang('<?php echo e($j); ?>','deskripsi',this.value,<?php echo e($urut); ?>)"><?php echo e($getVal('deskripsi')); ?></textarea>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('faq')">
        <h6>❓ FAQ (Pertanyaan yang Sering Diajukan)</h6>
        <i class="bi bi-chevron-down" id="arrow-faq"></i>
    </div>
    <div class="section-body" id="body-faq">
        <form action="<?php echo e(route('admin.landing-page.faq')); ?>" method="POST" id="faqForm">
            <?php echo csrf_field(); ?>
            <div id="faqContainer">
                <?php
                    $faqGrouped = [];
                    foreach ($konten['faq'] as $item) {
                        $faqGrouped[$item->urut][$item->key] = $item->value;
                    }
                    ksort($faqGrouped);
                ?>

                <?php $__currentLoopData = $faqGrouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $urut => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="faq-item-row" id="faq-<?php echo e($loop->index); ?>">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-size:.8rem;font-weight:600;color:">FAQ #<?php echo e($loop->iteration); ?></span>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                onclick="hapusFaq(this)" style="font-size:.75rem">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" style="font-size:.78rem">Pertanyaan</label>
                        <input type="text" name="faqs[<?php echo e($loop->index); ?>][pertanyaan]"
                               class="form-control form-control-sm"
                               value="<?php echo e($faq['pertanyaan'] ?? ''); ?>" required>
                    </div>
                    <div>
                        <label class="form-label" style="font-size:.78rem">Jawaban</label>
                        <textarea name="faqs[<?php echo e($loop->index); ?>][jawaban]"
                                  class="form-control form-control-sm" rows="3" required><?php echo e($faq['jawaban'] ?? ''); ?></textarea>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahFaq()">
                    <i class="bi bi-plus-circle me-1"></i> Tambah FAQ
                </button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Semua FAQ
                </button>
            </div>
        </form>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('syarat')">
        <h6>📋 Syarat Pendaftaran per Jenjang</h6>
        <i class="bi bi-chevron-down" id="arrow-syarat"></i>
    </div>
    <div class="section-body" id="body-syarat">
        <?php $__currentLoopData = ['SDIT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $syaratItems = $konten['syarat']->where('jenjang', $j)->sortBy('urut'); ?>
        <div class="border rounded-3 p-3 mb-3">
            <div class="fw-semibold mb-2" style="font-size:.9rem;color:">
                <i class="bi bi-mortarboard-fill me-1"></i> <?php echo e($j); ?>

            </div>
            <form action="<?php echo e(route('admin.landing-page.syarat')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="jenjang" value="<?php echo e($j); ?>">
                <div id="syarat-<?php echo e($j); ?>">
                    <?php $__currentLoopData = $syaratItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="syarat-item-row">
                        <input type="text" name="items[]" class="form-control form-control-sm"
                               value="<?php echo e($item->value); ?>" placeholder="Nama dokumen...">
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                onclick="this.closest('.syarat-item-row').remove()" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="d-flex gap-2 mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                            onclick="tambahSyarat('<?php echo e($j); ?>')">
                        <i class="bi bi-plus me-1"></i> Tambah Item
                    </button>
                    <button type="submit" class="btn btn-sm btn-success" style="font-size:.8rem">
                        <i class="bi bi-save me-1"></i> Simpan <?php echo e($j); ?>

                    </button>
                </div>
            </form>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('kontak')">
        <h6>📞 Informasi Kontak</h6>
        <i class="bi bi-chevron-down" id="arrow-kontak"></i>
    </div>
    <div class="section-body" id="body-kontak">
        <?php $__currentLoopData = [
            ['alamat',      'Alamat Sekolah', 'textarea'],
            ['no_telp',     'No. Telepon',    'text'],
            ['email',       'Email',          'email'],
            ['jam_layanan', 'Jam Layanan',    'text'],
            ['wa_admin',    'No. WA Admin',   'text'],
            ['maps_embed',  'Link Google Maps (URL)', 'url'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $val = $konten['kontak']->firstWhere('key', $key)?->value ?? ''; ?>
        <div class="field-row">
            <div class="field-label"><?php echo e($label); ?></div>
            <div class="field-input">
                <?php if($type === 'textarea'): ?>
                <textarea class="form-control form-control-sm" rows="2"
                    onchange="autoSave('kontak','<?php echo e($key); ?>',this.value)"><?php echo e($val); ?></textarea>
                <?php else: ?>
                <input type="<?php echo e($type); ?>" class="form-control form-control-sm"
                    value="<?php echo e($val); ?>"
                    onchange="autoSave('kontak','<?php echo e($key); ?>',this.value)">
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>



<div class="section-card">
    <div class="section-header" onclick="toggleSection('cta')">
        <h6>🚀 Teks Tombol CTA (Call to Action)</h6>
        <i class="bi bi-chevron-down" id="arrow-cta"></i>
    </div>
    <div class="section-body" id="body-cta">
        <?php $__currentLoopData = [
            ['judul',     'Judul CTA',       'text'],
            ['sub_judul', 'Sub Judul CTA',   'textarea'],
            ['btn_daftar','Teks Tombol Daftar','text'],
            ['btn_masuk', 'Teks Tombol Masuk','text'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $val = $konten['cta']->firstWhere('key', $key)?->value ?? ''; ?>
        <div class="field-row">
            <div class="field-label"><?php echo e($label); ?></div>
            <div class="field-input">
                <?php if($type === 'textarea'): ?>
                <textarea class="form-control form-control-sm" rows="2"
                    onchange="autoSave('cta','<?php echo e($key); ?>',this.value)"><?php echo e($val); ?></textarea>
                <?php else: ?>
                <input type="<?php echo e($type); ?>" class="form-control form-control-sm"
                    value="<?php echo e($val); ?>"
                    onchange="autoSave('cta','<?php echo e($key); ?>',this.value)">
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo e(csrf_token()); ?>';
let faqCount = <?php echo e($konten['faq']->pluck('urut')->unique()->count()); ?>;

// ── Auto-save field key-value ──
function autoSave(section, key, value) {
    fetch('<?php echo e(route("admin.landing-page.field")); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ section, key, value })
    })
    .then(r => r.json())
    .then(() => showToast('Tersimpan: ' + key))
    .catch(() => showToast('Gagal menyimpan!', true));
}

// ── Auto-save field jenjang ──
function autoSaveJenjang(jenjang, key, value, urut) {
    fetch('<?php echo e(route("admin.landing-page.jenjang")); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ jenjang, key, value, urut })
    })
    .then(r => r.json())
    .then(() => showToast('Tersimpan!'))
    .catch(() => showToast('Gagal!', true));
}

// ── Toast notifikasi ──
function showToast(msg, error = false) {
    const t = document.getElementById('saveToast');
    document.getElementById('toastMsg').textContent = msg;
    t.style.background = error ? '#dc3545' : '';
    t.style.display = 'block';
    setTimeout(() => t.style.display = 'none', 2500);
}

// ── Toggle section (accordion) ──
function toggleSection(id) {
    const body  = document.getElementById('body-' + id);
    const arrow = document.getElementById('arrow-' + id);
    const isOpen = body.style.display !== 'none';
    body.style.display = isOpen ? 'none' : 'block';
    arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

// ── Tutup semua section saat load, buka yang pertama ──
document.addEventListener('DOMContentLoaded', () => {
    ['profil','hero','jenjang','faq','syarat','kontak','cta'].forEach((id, i) => {
        const body = document.getElementById('body-' + id);
        if (body && i > 0) body.style.display = 'none';
    });
});

// ── Tambah FAQ baru ──
function tambahFaq() {
    const container = document.getElementById('faqContainer');
    const i = faqCount++;
    const div = document.createElement('div');
    div.className = 'faq-item-row';
    div.id = 'faq-' + i;
    div.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size:.8rem;font-weight:600;color:">FAQ Baru</span>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusFaq(this)" style="font-size:.75rem">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
        <div class="mb-2">
            <label class="form-label" style="font-size:.78rem">Pertanyaan</label>
            <input type="text" name="faqs[${i}][pertanyaan]" class="form-control form-control-sm" placeholder="Tulis pertanyaan..." required>
        </div>
        <div>
            <label class="form-label" style="font-size:.78rem">Jawaban</label>
            <textarea name="faqs[${i}][jawaban]" class="form-control form-control-sm" rows="3" placeholder="Tulis jawaban..." required></textarea>
        </div>`;
    container.appendChild(div);
    div.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ── Hapus FAQ ──
function hapusFaq(btn) {
    if (confirm('Hapus FAQ ini?')) {
        btn.closest('.faq-item-row').remove();
    }
}

// ── Tambah item syarat ──
function tambahSyarat(jenjang) {
    const container = document.getElementById('syarat-' + jenjang);
    const div = document.createElement('div');
    div.className = 'syarat-item-row';
    div.innerHTML = `
        <input type="text" name="items[]" class="form-control form-control-sm" placeholder="Nama dokumen...">
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.syarat-item-row').remove()">
            <i class="bi bi-trash"></i>
        </button>`;
    container.appendChild(div);
    div.querySelector('input').focus();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\coding\sditnurulummah\resources\views\admin\landing_page\index.blade.php ENDPATH**/ ?>