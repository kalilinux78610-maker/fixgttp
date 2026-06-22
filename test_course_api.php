<?php

use App\Models\Course;
use App\Support\CurriculumApi;

$course = Course::with(CurriculumApi::courseWithCurriculumRelations())->whereHas('modules', function ($query) {
    $query->whereHas('submodules', function ($sub) {
        $sub->whereHas('mcqQuestions');
    });
})->first();

if ($course) {
    $payload = CurriculumApi::module($course->modules->first());
    echo json_encode($payload, JSON_PRETTY_PRINT);
} else {
    echo "No such course\n";
}
