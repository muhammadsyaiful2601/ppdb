@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-bell me-2"></i>Notifikasi</h4>
    @if($notifikasis->total() > 0)
    <form action="{{ route('user.notifikasi.baca', 'all') }}" method="POST">
        @csrf
        {{-- Tombol tandai semua dibaca (opsional, perlu route tambahan) --}}
    </form>
    @endif
</div>

@if($notifikasis->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-bell-slash" style="font-size:3rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Belum Ada Notifikasi</h5>
            <p class="text-muted">Notifikasi dari panitia PPDB akan muncul di sini.</p>
        </div>
    </div>
@else
    @foreach($notifikasis as $notif)
    <div class="card mb-2 {{ !$notif->sudah_dibaca ? 'border-warning' : '' }}">
        <div class="card-body py-3">
            <div class="d-flex gap-3 align-items-start">
                {{-- Ikon tipe notifikasi --}}
                <div style="width:42px;height:42px;border-radius:10px;flex-shrink:0;
                    background:{{ !$notif->sudah_dibaca ? '#fff8e1' : '#f8f9fa' }};
                    display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    @switch($notif->tipe)
                        @case('pembayaran') 💳 @break
                        @case('hasil_seleksi') 🏆 @break
                        @case('daftar_ulang') 📝 @break
                        @default ℹ️
                    @endswitch
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            @if(!$notif->sudah_dibaca)
                                <span class="badge bg-warning text-dark me-1" style="font-size:.65rem">BARU</span>
                            @endif
                            <strong>{{ $notif->judul }}</strong>
                        </div>
                        <small class="text-muted ms-2 flex-shrink-0">{{ $notif->created_at->format('d M Y H:i') }}</small>
                    </div>
                    <p class="text-muted mb-2 mt-1" style="font-size:.88rem">{{ $notif->pesan }}</p>

                    <div class="d-flex gap-2 align-items-center">
                        @if($notif->pendaftaran)
                        <a href="{{ route('user.pendaftaran.status', $notif->pendaftaran) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-right me-1"></i> Lihat Pendaftaran
                        </a>
                        @endif
                        @if(!$notif->sudah_dibaca)
                        <form action="{{ route('user.notifikasi.baca', $notif) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-check2 me-1"></i> Tandai Dibaca
                            </button>
                        </form>
                        @else
                        <small class="text-muted"><i class="bi bi-check2-all me-1"></i>Dibaca {{ $notif->dibaca_at?->diffForHumans() }}</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <div class="mt-3">
        {{ $notifikasis->links() }}
    </div>
@endif
@endsection
