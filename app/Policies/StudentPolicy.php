<?php

namespace App\Policies;

class StudentPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('students');
    }
}