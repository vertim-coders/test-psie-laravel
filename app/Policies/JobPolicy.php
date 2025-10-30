<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function before(User $user)
    {
        if ($user->role === 'admin') return true;
    }

    public function create(User $user){ return false; }
    public function update(User $user, Job $job){ return false; }
    public function delete(User $user, Job $job){ return false; }
    public function view(User $user, Job $job){ return $user->role === 'admin'; }
}
