<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Import ini untuk menghapus berkas logo lama

class BankController extends Controller
{
    public function index()
    {
        $banks = Bank::orderBy('urutan')->get();
        return view('admin.bank.index', compact('banks'));
    }

    public function store(Request $request)
    {
        // 1. PERBAIKAN: Validasi harus memiliki aturan (rules) yang jelas
        $validated = $request->validate([
            'nama_bank'      => 'required|string|max:100',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama'      => 'required|string|max:100',
            'keterangan'     => 'nullable|string',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024', // Batasi maksimal 1MB
        ]);

        // Hitung nomor urutan otomatis
        $maxUrutan = Bank::max('urutan') ?? 0;

        $validated['is_aktif'] = true;
        $validated['urutan']   = $maxUrutan + 1;

        // 2. PERBAIKAN: Logika simpan berkas logo jika diunggah oleh admin
        if ($request->hasFile('logo')) {
            $pathLogo = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $pathLogo;
        }

        // Simpan data ke database
        Bank::create($validated);

        return back()->with('success', '✅ Rekening bank berhasil ditambahkan!');
    }

    public function update(Request $request, Bank $bank)
    {
        // 1. PERBAIKAN: Tambahkan validasi untuk berkas logo di fungsi update
        $validated = $request->validate([
            'nama_bank'      => 'required|string|max:100',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama'      => 'required|string|max:100',
            'keterangan'     => 'nullable|string',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024',
        ]);

        // Ambil nilai status aktif dari switch/checkbox form admin
        $validated['is_aktif'] = $request->boolean('is_aktif');

        // 2. PERBAIKAN: Logika ganti berkas logo lama dengan yang baru
        if ($request->hasFile('logo')) {
            // Hapus berkas logo lama dari storage jika memang sebelumnya sudah ada berkasnya
            if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
                Storage::disk('public')->delete($bank->logo);
            }

            // Simpan berkas logo yang baru diunggah
            $pathLogo = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $pathLogo;
        }

        // Perbarui data di database
        $bank->update($validated);

        return back()->with('success', '✅ Rekening bank berhasil diperbarui!');
    }

    public function destroy(Bank $bank)
    {
        // OPSIONAL TAPI BAGUS: Jika bank dihapus, hapus juga file logonya dari storage agar hemat memori
        if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
            Storage::disk('public')->delete($bank->logo);
        }

        $bank->delete();
        return back()->with('success', '🗑️ Rekening bank berhasil dihapus.');
    }
}
