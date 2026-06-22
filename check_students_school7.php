<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$students = \App\Models\Student::where('school_id', 7)->with('user')->get();
echo "Total students in school 7: " . $students->count() . "\n";
foreach ($students as $s) {
    echo "- " . ($s->user ? $s->user->email : 'No user') . " | Class ID: " . $s->class_id . " | Active: " . $s->is_active . "\n";
}

$facultyUser = \App\Models\User::where('email', 'fac1@gmail.com')->first();
if ($facultyUser && $facultyUser->faculty) {
    $f = $facultyUser->faculty;
    echo "\nFac1 school_id: " . $f->school_id . "\n";
    echo "Fac1 class_id: " . json_encode($f->class_id) . "\n";
}
