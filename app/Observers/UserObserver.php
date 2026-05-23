<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * When a coordinator/principal changes their institute type,
     * cascade the change to all schools they coordinate.
     */
    public function updated(User $user): void
    {
        if ($user->wasChanged('institute') && $user->hasRole(['National Coordinator', 'Principal'])) {
            if ($user->institute !== 'both') {
                $user->coordinatedSchools()->update(['institute' => $user->institute]);
            }
        }
    }

    /**
     * Cascade-delete associated Student and Faculty profiles
     * when a User is soft-deleted.
     */
    public function deleting(User $user): void
    {
        $user->student()?->delete();
        $user->faculty()?->delete();
    }
}
