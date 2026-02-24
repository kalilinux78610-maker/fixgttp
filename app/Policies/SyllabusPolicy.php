<?php

namespace App\Policies;

class SyllabusPolicy extends BasePolicy
{
    public function __construct()
    {
        parent::__construct('syllabus');
    }
}