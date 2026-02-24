<?php

namespace App\Policies;

class HomeworkPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('homework');
    }
}