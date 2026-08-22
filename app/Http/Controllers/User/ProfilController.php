<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function show()
    {
        // Menggunakan auth()->user() langsung sudah benar
        return view('user.profil.show', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'nik'   => ['required', 'string', 'digits:16', Rule::unique('users')->ignore($user->id)],
        ]);

        // Cek apakah email berubah
        if ($validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        // Isi data lainnya
        $user->name = $validated['name'];
        $user->no_hp = $validated['no_hp'];
        $user->email = $validated['email'];
        $user->nik = $validated['nik'];

        $user->save(); // Lebih aman daripada update($validated) jika ada field yang belum di-fillable

        // Simpan perubahan ke database
        $user->save();

        // Cukup langsung redirect tanpa kirim notifikasi verifikasi email
        return redirect()->route('user.profil.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama'         => ['required'],
            'password'              => ['required', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama yang Anda masukkan salah.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('user.profil.show')
            ->with('success', '🔐 Password berhasil diperbarui!');
    }
}
