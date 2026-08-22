<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Validasi: NIK dan Email sekarang WAJIB (Required)
        $request->validate([
            'name'     => 'required|string|max:255',
            'nik'      => 'required|string|digits:16|unique:users,nik',
            'no_hp'    => 'required|string|digits_between:10,13',
            'email'    => 'required|email|unique:users,email', // Sudah Required
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nik.required'          => 'NIK wajib diisi.',
            'nik.digits'            => 'NIK harus 16 digit angka.',
            'nik.unique'            => 'NIK sudah terdaftar.',
            'no_hp.required'        => 'No. HP wajib diisi.',
            'no_hp.digits_between'  => 'No. HP harus 10–13 digit angka.',
            'email.required'        => 'Email wajib diisi.',
            'email.unique'          => 'Email sudah terdaftar.',
        ]);

        // Simpan data ke database
        $user = User::create([
            'name'     => $request->name,
            'nik'      => $request->nik,
            'no_hp'    => $request->no_hp,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user', // Otomatis jadi user/orang tua
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('user.dashboard'));
    }
}
