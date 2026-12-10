<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManajemenAdminController extends Controller
{
    public function index(): View
    {
        $this->ensureHeadmaster();

        $admins = User::where('role', 'admin')->latest()->get();

        return view('kepala_sekolah.manajemen_admin.index', compact('admins'));
    }

    public function create(): View
    {
        $this->ensureHeadmaster();

        return view('kepala_sekolah.manajemen_admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureHeadmaster();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        return redirect()->route('kepala_sekolah.manajemen-admin.index')
            ->with('success', 'Akun admin berhasil dibuat.');
    }

    public function edit(User $manajemen_admin): View
    {
        $this->ensureHeadmaster();
        $this->ensureAdminAccount($manajemen_admin);

        return view('kepala_sekolah.manajemen_admin.edit', ['admin' => $manajemen_admin]);
    }

    public function update(Request $request, User $manajemen_admin): RedirectResponse
    {
        $this->ensureHeadmaster();
        $this->ensureAdminAccount($manajemen_admin);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($manajemen_admin->id)],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $manajemen_admin->name = $validated['name'];
        $manajemen_admin->email = $validated['email'];
        $manajemen_admin->no_hp = $validated['no_hp'];
        $manajemen_admin->email_verified_at ??= now();

        if (!empty($validated['password'])) {
            $manajemen_admin->password = Hash::make($validated['password']);
        }

        $manajemen_admin->save();

        return redirect()->route('kepala_sekolah.manajemen-admin.index')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(User $manajemen_admin): RedirectResponse
    {
        $this->ensureHeadmaster();
        $this->ensureAdminAccount($manajemen_admin);

        if ($manajemen_admin->is(auth()->user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Akun admin terakhir tidak dapat dihapus.');
        }

        $manajemen_admin->delete();

        return redirect()->route('kepala_sekolah.manajemen-admin.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }

    private function ensureAdminAccount(User $user): void
    {
        abort_unless($user->role === 'admin', 404);
    }

    private function ensureHeadmaster(): void
    {
        abort_unless(auth()->user()?->role === 'kepala_sekolah', 403);
    }
}
