<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$faculty = \App\Models\Faculty::whereHas('user', function($q) { $q->where('email', 'fac1@gmail.com'); })->first();
$student = \App\Models\Student::where('is_active', true)->first();

if ($faculty && $student) {
    // Move faculty to the student's school
    $faculty->school_id = $student->school_id;
    $faculty->user->school_id = $student->school_id;
    $faculty->user->save();
    
    // Assign faculty to the student's class
    $classes = is_array($faculty->class_id) ? $faculty->class_id : [];
    if (!in_array($student->class_id, $classes)) {
        $classes[] = $student->class_id;
    }
    $faculty->class_id = $classes;
    $faculty->save();
    
    echo "Successfully moved fac1@gmail.com to School ID: " . $student->school_id . "\n";
    echo "Faculty now has access to Class ID: " . $student->class_id . "\n";
    
    $students = \App\Models\Student::where('school_id', $faculty->school_id)
        ->whereIn('class_id', $faculty->class_id)
        ->count();
    echo "Faculty should now see $students students in their dashboard.\n";
} else {
    echo "Could not find either faculty or student.\n";
}
