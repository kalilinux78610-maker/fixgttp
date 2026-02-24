<?php

namespace App\Policies;

class SchoolPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('schools');
    }
}