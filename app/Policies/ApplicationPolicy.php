<?php

namespace App\Policies;

use App\Models\User;

class ApplicationPolicy
{
    /**
     * Create a new policy instance.
     */
    public function before(User $user)
    {
        return $user->role === 'admin';
    }
}
