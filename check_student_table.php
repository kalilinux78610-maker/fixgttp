<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('email', 'semsurti4307@gmail.com')->first();
if ($user) {
    echo "User ID: " . $user->id . "\n";
    $student = \App\Models\Student::where('user_id', $user->id)->first();
    if ($student) {
        echo "Found in students table.\n";
    } else {
        echo "NO RECORD in students table!\n";
        echo "Attempting to create one or see what school they belong to...\n";
        echo "User school_id: " . $user->school_id . "\n";
        
        // Let's create the student record so it works.
        if ($user->school_id) {
            $s = new \App\Models\Student();
            $s->user_id = $user->id;
            $s->school_id = $user->school_id;
            $s->is_active = true;
            $s->roll_number = 'TEST-123';
            // Default class for testing
            $s->class_id = 8;
            $s->institute = 'School';
            $s->save();
            echo "Created Student record for semsurti4307@gmail.com linked to School ID " . $user->school_id . " and Class 8.\n";
            
            // Also ensure fac1 has this school and class
            $facultyUser = \App\Models\User::where('email', 'fac1@gmail.com')->first();
            if ($facultyUser && $facultyUser->faculty) {
                $f = $facultyUser->faculty;
                $f->school_id = $user->school_id;
                $f->user->school_id = $user->school_id;
                $f->user->save();
                
                $classes = is_array($f->class_id) ? $f->class_id : [];
                if (!in_array(8, $classes)) {
                    $classes[] = 8;
                }
                $f->class_id = $classes;
                $f->save();
                echo "Updated fac1@gmail.com to match this school and class.\n";
            }
        }
    }
} else {
    echo "User not found.\n";
}
