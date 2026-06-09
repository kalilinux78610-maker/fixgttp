<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('users');
    }

    protected function checkRoleHierarchy(User $authUser, User $model): bool
    {
        if ($authUser->hasRole('Super Admin')) {
            return true;
        }

        if ($authUser->hasRole('Admin')) {
            return ! $model->hasRole('Super Admin');
        }

        if ($authUser->hasRole('Principal')) {
            return ! $model->hasAnyRole(['Super Admin', 'Admin', 'National Coordinator']);
        }

        if ($authUser->hasRole('National Coordinator')) {
            return ! $model->hasAnyRole(['Super Admin', 'Admin']);
        }

        if ($authUser->hasRole('Faculty')) {
            return ! $model->hasAnyRole(['Super Admin', 'Admin', 'Principal', 'Faculty']);
        }

        return false;
    }

    public function update(User $user, $model): bool
    {
        if (! parent::update($user, $model)) {
            return false;
        }

        return $this->checkRoleHierarchy($user, $model);
    }

    public function delete(User $user, $model): bool
    {
        if (! parent::delete($user, $model)) {
            return false;
        }

        return $this->checkRoleHierarchy($user, $model);
    }
}
