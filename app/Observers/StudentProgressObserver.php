<?php

namespace App\Observers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\StudentProgress;

class StudentProgressObserver
{
    /**
     * When a StudentProgress record is saved (created or updated),
     * check if the student has now completed all modules of the course.
     * If yes and no certificate exists yet, auto-create one.
     */
    public function saved(StudentProgress $progress): void
    {
        // Only act when status is approved
        if ($progress->status !== 'approved') {
            return;
        }

        $userId   = $progress->user_id;
        $courseId = $progress->course_id;

        if (! $userId || ! $courseId) {
            return;
        }

        /** @var Course $course */
        $course = Course::with(['modules.submodules', 'modules.criterias'])->find($courseId);

        if (! $course) {
            return;
        }

        // Check if all modules are completed
        $allCompleted = $course->modules->isNotEmpty()
            && $course->modules->every(fn ($module) => $module->isCompletedByUser($userId));

        if (! $allCompleted) {
            return;
        }

        // Avoid duplicate certificates for same student + course
        $alreadyExists = Certificate::where('student_id', $userId)
            ->whereJsonContains('course_ids', $courseId)
            ->exists();

        if ($alreadyExists) {
            return;
        }

        // Auto-create certificate
        $student = $progress->user;

        Certificate::create([
            'student_id'   => $userId,
            'school_id'    => $student?->school_id ?? null,
            'course_ids'   => [$courseId],
            'course_name'  => $course->title,
            'type'         => 'Completion',
            'academic_year' => date('Y') . '-' . (date('y') + 1),
            'issued_at'    => now(),
        ]);
    }
}
