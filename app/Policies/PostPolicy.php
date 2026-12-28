<?php

namespace App\Policies;

use App\Models\User;

/**
 * Berita dan pengumuman dapat dikelola admin maupun editor sesuai PRD.
 */
class PostPolicy extends BasePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true) ? true : null;
    }
}
