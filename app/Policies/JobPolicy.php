<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Job;

class JobPolicy
{
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin'){
            return true;
        }
    }

    public function create(User $user){ return false; }
    public function update(User $user, Job $job){ return false; }
    public function delete(User $user, Job $job){ return false; }
    public function view(User $user, Job $job){ return $user->role === 'admin'; }
}
