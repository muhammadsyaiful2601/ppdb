@extends('layouts.app')
@section('title', 'Edit Link WA Umum')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan PPDB</h4>
            <small class="text-muted">Kelola konfigurasi pendaftaran per jenjang</small>
        </div>
    </div>

    {{-- Kartu edit — konsisten dengan tampilan kartu WA Umum di halaman index --}}
    <form action="{{ route('admin.pengaturan.update_umum') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="max-width:640px;border:1px solid #9FE1CB;border-radius:12px;overflow:hidden">

            {{-- Header hijau (sama persis dengan index) --}}
            <div class="d-flex align-items-center gap-3 py-3 px-4" style="background:#E1F5EE;border-bottom:1px solid #9FE1CB">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                    style="width:40px;height:40px;background:#1D9E75">
                    <i class="bi bi-whatsapp text-white fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="color:#085041;font-size:.95rem">
                        Link Grup WA Umum
                    </div>
                    <div style="font-size:.78rem;color:#0F6E56">
                        Langkah 4 — muncul setelah pembayaran diverifikasi
                    </div>
                </div>
                <span class="badge rounded-pill" style="background:#9FE1CB;color:#085041;font-size:.72rem">
                    Semua jenjang
                </span>
            </div>

            {{-- Body: input URL --}}
            <div class="px-4 py-3" style="background:#fff">
                <label class="form-label mb-1"
                    style="font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:#888">
                    URL Grup WhatsApp
                </label>
                <input type="url" name="link_wa_umum" class="form-control @error('link_wa_umum') is-invalid @enderror"
                    value="{{ old('link_wa_umum', $linkWaUmum ?? '') }}" placeholder="https://chat.whatsapp.com/..."
                    style="font-size:.9rem">
                @error('link_wa_umum')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="mt-1" style="font-size:.75rem;color:#888">
                    Pastikan URL diawali dengan <code>https://chat.whatsapp.com/</code>
                </div>
            </div>

            {{-- Footer: info + tombol aksi --}}
            <div class="d-flex justify-content-between align-items-center px-4 py-3"
                style="background:#f8fffe;border-top:1px solid #e0f4ee">
                <div class="d-flex align-items-center gap-2" style="font-size:.78rem;color:#555">
                    <i class="bi bi-info-circle text-info"></i>
                    Tampil otomatis setelah admin verifikasi bukti bayar.
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('admin/pengaturan') }}" class="btn btn-sm" style="border:1px solid #ccc;color:#555">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-sm" style="background:#1D9E75;color:#fff;border:none">
                        <i class="bi bi-save me-1"></i> Simpan Link
                    </button>
                </div>
            </div>

        </div>
    </form>

@endsection
