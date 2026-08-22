<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credential = $request->input('credential'); // NIK atau email

        // Deteksi: apakah input berupa email atau NIK
        $isEmail = filter_var($credential, FILTER_VALIDATE_EMAIL);

        $request->validate([
            'credential' => 'required|string',
            'password'   => 'required|string',
        ], [
            'credential.required' => 'NIK atau email wajib diisi.',
            'password.required'   => 'Password wajib diisi.',
        ]);

        // Jika input berisi angka semua (bukan email), pastikan tepat 16 digit
        // sebelum mencoba autentikasi — supaya pesan errornya jelas ("format
        // NIK salah"), bukan tercampur dengan pesan "password salah".
        if (!$isEmail && ctype_digit($credential) && strlen($credential) !== 16) {
            throw ValidationException::withMessages([
                'credential' => 'NIK harus 16 digit angka. Anda memasukkan ' . strlen($credential) . ' digit.',
            ]);
        }

        // Coba login
        $loginSuccess = false;

        if ($isEmail) {
            // Login dengan email (admin & kepala sekolah)
            $loginSuccess = Auth::attempt([
                'email'    => $credential,
                'password' => $request->password,
            ], $request->boolean('remember'));
        } else {
            // Login dengan NIK (user/orang tua)
            $loginSuccess = Auth::attempt([
                'nik'      => $credential,
                'password' => $request->password,
            ], $request->boolean('remember'));
        }

        if (!$loginSuccess) {
            throw ValidationException::withMessages([
                'credential' => 'NIK/email atau password salah. Silakan coba lagi.',
            ]);
        }

        $request->session()->regenerate();

        // Redirect berdasarkan role
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->isKepalaSekolah()) {
            return redirect()->intended(route('kepala_sekolah.dashboard'));
        } else {
            return redirect()->intended(route('user.dashboard'));
        }
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
