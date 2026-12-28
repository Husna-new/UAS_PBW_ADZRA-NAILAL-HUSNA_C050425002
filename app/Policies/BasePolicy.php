<?php

namespace App\Policies;

use App\Models\User;

/**
 * Politik dasar: admin memperoleh seluruh kemampuan, selain itu ditolak
 * kecuali di-override oleh policy modul tertentu (misalnya PostPolicy).
 */
abstract class BasePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user): bool
    {
        return false;
    }

    public function delete(User $user): bool
    {
        return false;
    }
}
