<?php

namespace App\Policies;

class VolunteerAssignmentPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('volunteer_assignments');
    }
}