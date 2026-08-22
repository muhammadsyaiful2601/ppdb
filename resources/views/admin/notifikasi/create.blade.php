@extends('layouts.app')
@section('title', 'Kirim Notifikasi')

@section('content')
<div class="card" style="max-width:600px;margin:auto">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-send me-2"></i>Kirim Notifikasi</h5>
        <small class="text-white opacity-75">Kepada: {{ $pendaftaran->user->name }} — {{ $pendaftaran->nama_siswa }}</small>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.notifikasi.store', $pendaftaran) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tipe Notifikasi</label>
                <select name="tipe" class="form-select" required>
                    <option value="info">ℹ️ Info Umum</option>
                    <option value="pembayaran">💳 Pembayaran</option>
                    <option value="hasil_seleksi">🏆 Hasil Seleksi</option>
                    <option value="daftar_ulang">📝 Daftar Ulang</option>
                    <option value="umum">📢 Pengumuman</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Judul Notifikasi</label>
                <input type="text" name="judul" class="form-control" placeholder="Judul singkat..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Isi Pesan</label>
                <textarea name="pesan" class="form-control" rows="5" placeholder="Tulis pesan yang akan dilihat user..." required></textarea>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-send me-1"></i> Kirim Notifikasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
