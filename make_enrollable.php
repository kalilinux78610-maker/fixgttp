<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;

$course = Course::find(11);
if ($course) {
    $course->is_enrollable = true;
    $course->save();
    echo "Course 11 is now enrollable.\n";
} else {
    echo "Course 11 not found.\n";
}
