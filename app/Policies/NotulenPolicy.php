<?php

namespace App\Policies;

use App\Models\Notulen;
use App\Models\User;

class NotulenPolicy
{
    /**
     * Semua pengguna bisa melihat daftar notulen (filter dibatasi di controller).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Bisa melihat detail notulen jika punya role tertentu atau pemilik.
     */
    public function view(User $user, Notulen $notulen): bool
    {
        return in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis'])
            || $user->id === $notulen->user_id;
    }

    /**
     * Bisa membuat notulen jika punya role tertentu.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'sekretaris', 'notulis', 'seksi']);
    }

    /**
     * Bisa mengedit notulen jika admin, pimpinan, sekretaris, notulis, atau pemilik.
     */
    public function update(User $user, Notulen $notulen): bool
    {
        return in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis'])
            || $user->id === $notulen->user_id;
    }

    /**
     * Bisa menghapus notulen jika admin, pimpinan, notulis, atau pemilik.
     */
    public function delete(User $user, Notulen $notulen): bool
    {
        return in_array($user->role, ['admin', 'pimpinan', 'notulis'])
            || $user->id === $notulen->user_id;
    }

    /**
     * Hanya admin bisa restore notulen.
     */
    public function restore(User $user, Notulen $notulen): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Hanya admin bisa force delete notulen.
     */
    public function forceDelete(User $user, Notulen $notulen): bool
    {
        return $user->role === 'admin';
    }
}
