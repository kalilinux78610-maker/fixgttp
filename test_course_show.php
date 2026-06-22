<?php

use App\Models\Course;
use App\Support\CurriculumApi;

$course = Course::with(CurriculumApi::courseWithCurriculumRelations())
    ->whereHas('modules', function ($query) {
        $query->whereHas('submodules', function ($sub) {
            $sub->whereHas('mcqQuestions');
        });
    })
    ->first();

if (!$course) {
    echo "Course not found\n";
    exit;
}

$payload = [
    'modules' => $course->modules
        ->map(fn ($module) => CurriculumApi::module($module, null))
        ->values()
];

echo json_encode($payload, JSON_PRETTY_PRINT);
