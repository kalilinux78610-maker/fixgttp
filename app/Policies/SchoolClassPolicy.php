<?php

namespace App\Policies;

class SchoolClassPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('classes');
    }
}