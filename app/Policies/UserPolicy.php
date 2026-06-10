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
        // Cannot edit yourself through this check (self-edit handled elsewhere)
        if ($authUser->id === $model->id) {
            return true;
        }

        if ($authUser->hasRole('Super Admin')) {
            // Super Admin → can edit/delete everyone
            return true;
        }

        if ($authUser->hasRole('Admin')) {
            // Admin → can edit/delete National Coordinator and Principal only (NOT Super Admin or Admin)
            return $model->hasAnyRole(['National Coordinator', 'Principal'])
                && !$model->hasAnyRole(['Super Admin', 'Admin']);
        }

        if ($authUser->hasRole('National Coordinator')) {
            // National Coordinator → can edit/delete Principals only (not self or NC or Admin/SA)
            return $model->hasRole('Principal')
                && !$model->hasAnyRole(['Super Admin', 'Admin', 'National Coordinator']);
        }

        if ($authUser->hasRole('Principal')) {
            // Principal → cannot edit/delete anyone (NC is visible but read-only)
            return false;
        }

        if ($authUser->hasRole('Faculty')) {
            // Faculty → cannot edit/delete anyone
            return false;
        }

        return false;
    }

    public function update(User $user, $model): bool
    {
        if (!parent::update($user, $model)) {
            return false;
        }

        return $this->checkRoleHierarchy($user, $model);
    }

    public function delete(User $user, $model): bool
    {
        if (!parent::delete($user, $model)) {
            return false;
        }

        return $this->checkRoleHierarchy($user, $model);
    }
}
