<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$student = \App\Models\Student::whereHas('user', function($q){ $q->where('email', 'semsurti4307@gmail.com'); })->first();
if (!$student) { die("Student not found\n"); }
$user = $student->user;

$courses = \App\Models\Course::publishedForUser($user)
    ->whereHas('enrolledUsers', fn($q) => $q->where('users.id', $user->id))
    ->with(['modules.submodules'])
    ->get();

echo "User: " . $user->name . " (ID: " . $user->id . ")\n";
echo "Total enrolled & published courses: " . $courses->count() . "\n\n";

$totalProgress = 0;
foreach ($courses as $course) {
    echo "Course: " . $course->title . " (ID: " . $course->id . ")\n";
    $cp = $course->calculateProgress($user->id);
    echo "  -> Progress: " . $cp . "%\n";
    $totalProgress += $cp;
}

if ($courses->count() > 0) {
    echo "\nTotal Sum: " . $totalProgress . "\n";
    echo "Average (Total Sum / " . $courses->count() . "): " . round($totalProgress / $courses->count()) . "%\n";
}
