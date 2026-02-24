<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Spatie\Permission\Models\Permission;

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

        if (! Permission::where('name', $permission)->where('guard_name', 'web')->exists()) {
            return false;
        }

        return $user->hasPermissionTo($permission);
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