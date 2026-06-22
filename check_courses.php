<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$course = \App\Models\Course::with(\App\Support\CurriculumApi::courseWithCurriculumRelations())->find(7);
if ($course) {
    echo json_encode($course->modules->map(function ($m) {
        return \App\Support\CurriculumApi::module($m, 1);
    })->toArray(), JSON_PRETTY_PRINT);
} else {
    echo "Course not found";
}
