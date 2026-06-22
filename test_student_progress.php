<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$student = \App\Models\Student::whereHas('user', function($q){ $q->where('email', 'semsurti4307@gmail.com'); })->first();
if ($student) {
    echo "Student ID: " . $student->id . "\n";
    echo "User ID: " . $student->user_id . "\n";
    echo "Calculating progress...\n";
    $progress = $student->calculateOverallProgress();
    echo "Progress returned: " . $progress . "%\n";
} else {
    echo "Student not found.\n";
}
