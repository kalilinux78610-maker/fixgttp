<?php

namespace App\Policies;

class SettingPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('settings');
    }
}