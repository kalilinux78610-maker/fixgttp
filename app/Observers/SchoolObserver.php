<?php

namespace App\Observers;

use App\Models\School;

class SchoolObserver
{
    /**
     * When a school's institute type changes, sync it to the
     * assigned national coordinator (if one exists).
     *
     * Fixes operator precedence bug from the original booted() logic.
     */
    public function updated(School $school): void
    {
        if ($school->wasChanged('institute') && ($school->national_coordinator_id || $school->principal_id)) {
            $coordinator = $school->nationalCoordinator;
            if ($coordinator) {
                $coordinator->update(['institute' => $school->institute]);
            }
        }
    }
}
