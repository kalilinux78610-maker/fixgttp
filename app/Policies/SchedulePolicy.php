<?php

namespace App\Policies;

class SchedulePolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('schedules');
    }
}