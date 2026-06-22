<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$studentUser = \App\Models\User::where('email', 'semsurti4307@gmail.com')->first();
if ($studentUser && $studentUser->student) {
    $student = $studentUser->student;
    echo "Student: " . $studentUser->email . "\n";
    echo "School ID: " . $student->school_id . "\n";
    echo "Class ID: " . $student->class_id . "\n";
    echo "Active: " . ($student->is_active ? 'Yes' : 'No') . "\n";
    
    // Check faculty
    $facultyUser = \App\Models\User::where('email', 'fac1@gmail.com')->first();
    if ($facultyUser && $facultyUser->faculty) {
        $faculty = $facultyUser->faculty;
        echo "\nFaculty: " . $facultyUser->email . "\n";
        echo "School ID: " . $faculty->school_id . "\n";
        echo "Class IDs: " . json_encode($faculty->class_id) . "\n";
        
        $matchSchool = ($student->school_id == $faculty->school_id);
        $classes = is_array($faculty->class_id) ? $faculty->class_id : [];
        $matchClass = in_array($student->class_id, $classes);
        
        echo "\nMatches School: " . ($matchSchool ? 'Yes' : 'No') . "\n";
        echo "Matches Class: " . ($matchClass ? 'Yes' : 'No') . "\n";
    }
} else {
    echo "Student not found.";
}

