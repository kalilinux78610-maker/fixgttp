<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('email', 'semsurti4307@gmail.com')->first();
if ($user) {
    // 1. Assign School ID to user
    $user->school_id = 7;
    $user->save();
    
    // 2. Create Student record
    $s = \App\Models\Student::where('user_id', $user->id)->first();
    if (!$s) {
        $s = new \App\Models\Student();
        $s->user_id = $user->id;
    }
    $s->school_id = 7;
    $s->is_active = true;
    $s->roll_number = 'TEST-999';
    $s->class_id = 8;
    $s->institute = 'School';
    $s->save();
    
    echo "Successfully linked semsurti4307@gmail.com to School 7 and Class 8!\n";
} else {
    echo "User not found.\n";
}
