<?php

namespace App\Policies;

class ProjectPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('projects');
    }
}