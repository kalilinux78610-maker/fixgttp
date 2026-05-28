<?php

namespace App\Observers;

use App\Models\SchoolClass;

class SchoolClassObserver
{
    public function saving(SchoolClass $schoolClass): void
    {
        if ($schoolClass->institute === 'college') {
            $schoolClass->name = null;
            $schoolClass->section = null;
        }

        if ($schoolClass->institute === 'school') {
            $schoolClass->program = null;
            $schoolClass->department = null;
            $schoolClass->semester = null;
        }
    }

    public function created(SchoolClass $schoolClass): void {}

    public function updated(SchoolClass $schoolClass): void {}

    public function deleted(SchoolClass $schoolClass): void {}

    public function restored(SchoolClass $schoolClass): void {}

    public function forceDeleted(SchoolClass $schoolClass): void {}
}