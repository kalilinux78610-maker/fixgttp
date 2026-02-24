<?php

namespace App\Policies;

class NoticePolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('notices');
    }
}