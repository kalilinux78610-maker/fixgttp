<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BasePolicy
{
    use HandlesAuthorization;

    protected string $module;

    public function __construct(string $module)
    {
        $this->module = $module;
    }

    protected function check(User $user, string $action): bool
    {
        $permission = "{$action}_{$this->module}";

        // Spatie's hasPermissionTo() returns false if the permission
        // doesn't exist (catches PermissionDoesNotExist internally).
        // No need for a separate DB query to verify existence.
        try {
            return $user->hasPermissionTo($permission);
        } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
            return false;
        }
    }

    public function viewAny(User $user): bool
    {
        return $this->check($user, 'view');
    }

    public function view(User $user, $model): bool
    {
        return $this->check($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->check($user, 'create');
    }

    public function update(User $user, $model): bool
    {
        return $this->check($user, 'edit');
    }

    public function delete(User $user, $model): bool
    {
        return $this->check($user, 'delete');
    }
}