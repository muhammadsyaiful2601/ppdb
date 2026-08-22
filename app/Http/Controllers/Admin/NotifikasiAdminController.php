<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiAdminController extends Controller
{
    public function index(Request $request)
{
    $query = Notifikasi::with(['user', 'pendaftaran'])
        ->latest();

    // ── Filter pencarian nama user atau judul ──
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($u) use ($search) {
                $u->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->orWhere('judul', 'like', '%' . $search . '%');
        });
    }

    // ── Filter tipe notifikasi ──
    if ($request->filled('tipe')) {
        $query->where('tipe', $request->tipe);
    }

    $notifikasis = $query->paginate(20)->withQueryString();

    return view('admin.notifikasi.index', compact('notifikasis'));
}

    public function create(Pendaftaran $pendaftaran)
    {
        return view('admin.notifikasi.create', compact('pendaftaran'));
    }

    // Kirim notifikasi manual
    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'tipe'  => 'required|in:info,pembayaran,hasil_seleksi,daftar_ulang,umum',
        ]);

        Notifikasi::create([
            'user_id'        => $pendaftaran->user_id,
            'pendaftaran_id' => $pendaftaran->id,
            'judul'          => $request->judul,
            'pesan'          => $request->pesan,
            'tipe'           => $request->tipe,
        ]);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Notifikasi berhasil dikirim ke ' . $pendaftaran->user->name);
    }
}

