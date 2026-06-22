<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pending = \App\Models\StudentProgress::whereIn('status', ['pending', 'submitted'])->get();

if ($pending->isEmpty()) {
    echo "No pending submissions found in the database.\n";
    
    // Let's create a fake one for Course ID 9 so the user can test!
    $course = \App\Models\Course::find(9);
    $student = \App\Models\Student::first();
    
    if ($course && $student) {
        $module = $course->modules()->first();
        $submodule = $module ? $module->submodules()->first() : null;
        
        if ($module) {
            $progress = new \App\Models\StudentProgress();
            $progress->user_id = $student->user_id;
            $progress->course_id = $course->id;
            $progress->module_id = $module->id;
            $progress->submodule_id = $submodule ? $submodule->id : null;
            $progress->status = 'pending';
            $progress->submitted_at = now();
            $progress->save();
            echo "Created a fake pending submission for Course ID 9!\n";
        } else {
            echo "Course 9 has no modules. Cannot create a fake submission.\n";
        }
    } else {
        echo "Course 9 or a Student was not found.\n";
    }
} else {
    echo "Found pending submissions in the following courses:\n";
    foreach ($pending as $p) {
        echo "Course ID: {$p->course_id} (Submission ID: {$p->id})\n";
    }
}
