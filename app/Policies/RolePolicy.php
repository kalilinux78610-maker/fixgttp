<?php

namespace App\Policies;

class RolePolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('roles');
    }
}