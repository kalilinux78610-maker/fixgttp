<?php

namespace App\Policies;

class FacultyFreeSlotPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('faculty_free_slots');
    }
}