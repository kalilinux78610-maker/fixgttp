<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$faculty = \App\Models\Faculty::whereHas('user', function($q) { $q->where('email', 'fac1@gmail.com'); })->first();
if ($faculty) {
    echo "Faculty Institute: " . $faculty->institute . "\n";
    echo "Faculty Class IDs: " . json_encode($faculty->class_id) . "\n";
    echo "Faculty Dept: " . json_encode($faculty->department) . "\n";
    echo "Faculty School ID: " . $faculty->school_id . "\n";

    $students = \App\Models\Student::where('school_id', $faculty->school_id)->count();
    echo "Total students in school: " . $students . "\n";
} else {
    echo "Faculty not found.\n";
}
