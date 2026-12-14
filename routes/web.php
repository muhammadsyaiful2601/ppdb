<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BankController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\LandingPageAdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\PendaftaranController;
use App\Http\Controllers\User\PembayaranController;
use App\Http\Controllers\User\DaftarUlangController;
use App\Http\Controllers\User\NotifikasiController;
use App\Http\Controllers\User\DokumenController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PendaftaranAdminController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\HasilSeleksiController;
use App\Http\Controllers\Admin\NotifikasiAdminController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\KepalaSekolah\KepalaSekolahController;
use App\Http\Controllers\KepalaSekolah\ManajemenAdminController;
use App\Http\Controllers\KepalaSekolah\ProfilController as ProfilKepalaSekolahController;
use App\Http\Controllers\Admin\LaporanController;

// ── Halaman Utama ──
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ============================================================
// AUTH ROUTES (Login, Register, Logout)
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dokumen/{dokumen}/file', [DokumenController::class, 'file'])->name('dokumen.file');
    Route::get('/pendaftaran/{pendaftaran}/dokumen/download', [DokumenController::class, 'downloadAll'])->name('dokumen.download-all');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'fileBukti'])->name('pembayaran.bukti');
});


// ============================================================
// USER ROUTES
// ============================================================
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran/{pendaftaran}/preview', [PendaftaranController::class, 'preview'])->name('pendaftaran.preview');


    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::post('/pendaftaran/{pendaftaran}/submit', [PendaftaranController::class, 'submit'])->name('pendaftaran.submit');

    Route::get('/pembayaran/{pendaftaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pendaftaran}', [PembayaranController::class, 'store'])->name('pembayaran.store');


    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'tandaiBaca'])->name('notifikasi.baca');

    Route::get('/daftar-ulang/{pendaftaran}', [DaftarUlangController::class, 'show'])->name('daftar_ulang.show');
    Route::post('/daftar-ulang/{pendaftaran}', [DaftarUlangController::class, 'konfirmasi'])->name('daftar_ulang.konfirmasi');


    Route::get('/status/{pendaftaran}', [PendaftaranController::class, 'status'])->name('pendaftaran.status');

    Route::get('/dokumen/{pendaftaran}', [DokumenController::class, 'show'])->name('dokumen.show');
    Route::post('/dokumen/{pendaftaran}/upload', [DokumenController::class, 'store'])->name('dokumen.upload');
    Route::delete('/dokumen/{pendaftaran}/{dokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});


// ============================================================
// ADMIN ROUTES
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // ── Pengaturan Umum (harus di atas Route::resource agar tidak bentrok) ──
    Route::get('/pengaturan/umum/edit', [PengaturanController::class, 'editUmum'])->name('pengaturan.umum.edit');
    Route::put('/pengaturan/umum',      [PengaturanController::class, 'updateUmum'])->name('pengaturan.update_umum');

    // ── Kelola Bank ──
    Route::prefix('bank')->name('bank.')->group(function () {
        Route::get('/',          [BankController::class, 'index'])  ->name('index');
        Route::post('/',         [BankController::class, 'store'])  ->name('store');
        Route::put('/{bank}',    [BankController::class, 'update']) ->name('update');
        Route::delete('/{bank}', [BankController::class, 'destroy'])->name('destroy');
    });


    // ── Dashboard & Profil ──
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilAdminController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilAdminController::class, 'updatePassword'])->name('profil.password');

    // ── Data Pendaftar (CRUD) ──
    Route::resource('pendaftaran', PendaftaranAdminController::class)
        ->except(['create', 'store']);

    // ── Verifikasi ──
    Route::post('/verifikasi/pembayaran/{pembayaran}', [VerifikasiController::class, 'pembayaran'])->name('verifikasi.pembayaran');
    Route::post('/verifikasi/dokumen/{dokumen}',       [VerifikasiController::class, 'dokumen'])->name('verifikasi.dokumen');

    // ── Hasil Seleksi ──
    Route::get('/hasil-seleksi/{pendaftaran}',  [HasilSeleksiController::class, 'show'])->name('hasil_seleksi.show');
    Route::post('/hasil-seleksi/{pendaftaran}', [HasilSeleksiController::class, 'store'])->name('hasil_seleksi.store');
    Route::put('/hasil-seleksi/{hasilSeleksi}', [HasilSeleksiController::class, 'update'])->name('hasil_seleksi.update');

    // ── Notifikasi ──
    Route::get('/notifikasi/kirim/{pendaftaran}',  [NotifikasiAdminController::class, 'create'])->name('notifikasi.create');
    Route::post('/notifikasi/kirim/{pendaftaran}', [NotifikasiAdminController::class, 'store'])->name('notifikasi.store');
    Route::get('/notifikasi', [NotifikasiAdminController::class, 'index'])->name('notifikasi.index');

    // ── Pengaturan PPDB (resource — otomatis include GET/PUT per jenjang) ──
    Route::resource('pengaturan', PengaturanController::class);
    Route::get('/export/pendaftaran', [PendaftaranAdminController::class, 'export'])->name('export.pendaftaran');

    // ── Landing Page ──
    Route::prefix('landing-page')->name('landing-page.')->group(function () {
        Route::get('/',               [LandingPageAdminController::class, 'index'])->name('index');
        Route::get('/jadwal',         [LandingPageAdminController::class, 'jadwal'])->name('jadwal');
        Route::put('/jadwal',         [LandingPageAdminController::class, 'updateJadwal'])->name('jadwal.update');
        Route::post('/field',         [LandingPageAdminController::class, 'updateField'])->name('field');
        Route::post('/faq',           [LandingPageAdminController::class, 'updateFaq'])->name('faq');
        Route::post('/syarat',        [LandingPageAdminController::class, 'updateSyarat'])->name('syarat');
        Route::post('/jenjang',       [LandingPageAdminController::class, 'updateJenjang'])->name('jenjang');
        Route::post('/toggle/{item}', [LandingPageAdminController::class, 'toggleItem'])->name('toggle');
        Route::get('/preview',        [LandingPageAdminController::class, 'preview'])->name('preview');
    });


    // ── Laporan ──
    Route::get('/pendaftaran/{pendaftaran}/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('pendaftaran.cetak-pdf');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
});


// ============================================================
// KEPALA SEKOLAH ROUTES
// ============================================================
Route::middleware(['auth', 'verified', 'kepala_sekolah'])->prefix('kepala-sekolah')->name('kepala_sekolah.')->group(function () {
    Route::get('/dashboard', [KepalaSekolahController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-pendaftar', [KepalaSekolahController::class, 'dataPendaftar'])->name('pendaftar');
    Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('export');
    Route::get('/profil', [ProfilKepalaSekolahController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilKepalaSekolahController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilKepalaSekolahController::class, 'updatePassword'])->name('profil.password');
    Route::patch('/pengaturan/{pengaturan}/toggle', [KepalaSekolahController::class, 'togglePendaftaran'])->name('pengaturan.toggle');
    Route::get('/jadwal-ppdb', [LandingPageAdminController::class, 'jadwal'])->name('jadwal');
    Route::put('/jadwal-ppdb', [LandingPageAdminController::class, 'updateJadwal'])->name('jadwal.update');
    Route::resource('manajemen-admin', ManajemenAdminController::class)->except(['show']);
});
