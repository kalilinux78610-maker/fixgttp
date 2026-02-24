<?php

namespace App\Policies;

class EventPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('events');
    }
}