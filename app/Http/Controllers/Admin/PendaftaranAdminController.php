<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranAdminController extends Controller
{
    // List semua pendaftar dengan filter
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['user', 'pembayaran', 'hasilSeleksi'])
            ->submitted(); // Hanya yang sudah submit

        // Filter berdasarkan jenjang
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search nama siswa atau nomor pendaftaran
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_siswa', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_pendaftaran', 'like', '%' . $request->search . '%');
            });
        }

        $pendaftarans = $query->latest()->paginate(15);

        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    // Detail pendaftar
    public function show(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load([
        'user',
        'dokumens',
        'pembayaran',
        'hasilSeleksi',
        'daftarUlang',
    ]);


        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    // Form edit data pendaftar (admin bisa edit apa saja)
    public function edit(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftaran.edit', compact('pendaftaran'));
    }

    // Update data pendaftar
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'nama_siswa'     => 'required|string|max:255',
            'jenjang'        => 'required|in:SDIT',
            'status'         => 'required|in:draft,submitted,review,lulus,tidak_lulus',
            'catatan_admin'  => 'nullable|string',
        ]);

        $pendaftaran->update($validated);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    // Hapus pendaftar
    public function destroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Data pendaftar berhasil dihapus.');
    }
}
