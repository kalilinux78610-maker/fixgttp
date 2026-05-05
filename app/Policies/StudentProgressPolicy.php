<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StudentProgress;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentProgressPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function view(User $user, StudentProgress $studentProgress): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function create(User $user): bool
    {
        return false; // Typically students create progress, not admins in this resource
    }

    public function update(User $user, StudentProgress $studentProgress): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function delete(User $user, StudentProgress $studentProgress): bool
    {
        return $user->hasRole('Super Admin');
    }
}
