<?php

namespace App\Policies;

class StudentAttendancePolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('student_attendances');
    }
}