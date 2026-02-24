<?php

namespace App\Policies;

class TimetableItemPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('timetable_items');
    }
}