<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$student = \App\Models\Student::where('is_active', true)->first();
if ($student) {
    echo "Found student in school: " . $student->school_id . "\n";
    $faculty = \App\Models\Faculty::where('school_id', $student->school_id)->with('user')->first();
    
    if ($faculty && $faculty->user) {
        $faculty->user->password = bcrypt('password');
        $faculty->user->save();
        
        // Also ensure faculty has the class of the student
        $classes = $faculty->class_id ?? [];
        if (!in_array($student->class_id, $classes)) {
            $classes[] = $student->class_id;
            $faculty->class_id = $classes;
            $faculty->save();
        }

        echo "Use this Faculty to see students:\n";
        echo "Email: " . $faculty->user->email . "\n";
        echo "Password: password\n";
    } else {
        echo "No faculty found in school " . $student->school_id . "\n";
    }
} else {
    echo "No students found in DB.\n";
}
