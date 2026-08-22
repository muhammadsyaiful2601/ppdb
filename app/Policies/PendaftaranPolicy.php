<?php

namespace App\Policies;

use App\Models\Pendaftaran;
use App\Models\User;

class PendaftaranPolicy
{
    /**
     * Izinkan semua user yang login untuk masuk ke halaman list pendaftaran.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * User hanya bisa melihat detail pendaftaran miliknya sendiri.
     */
    public function view(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->id === $pendaftaran->user_id;
    }

    /**
     * Izinkan semua user yang login untuk membuat pendaftaran baru.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * User hanya bisa mengubah data pendaftaran miliknya sendiri.
     */
    public function update(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->id === $pendaftaran->user_id;
    }

    /**
     * User hanya bisa menghapus pendaftaran miliknya sendiri.
     */
    public function delete(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->id === $pendaftaran->user_id;
    }

    // Restore dan ForceDelete bisa dibiarkan false jika tidak digunakan,
    // atau samakan logikanya dengan delete.
    public function restore(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->id === $pendaftaran->user_id;
    }

    public function forceDelete(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->id === $pendaftaran->user_id;
    }
}
