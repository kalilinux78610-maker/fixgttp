<?php

namespace App\Policies;

class SubjectPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('subjects');
    }
}