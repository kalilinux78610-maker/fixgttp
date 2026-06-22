<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'semsurti4307@gmail.com';
$user = \App\Models\User::where('email', $email)->first();

if ($user) {
    echo "Found user: " . $user->name . " (Role: " . $user->role . ")\n";
    if ($user->student) {
        echo "- Is a Student in School ID: " . $user->student->school_id . "\n";
    }
    if ($user->faculty) {
        echo "- Is a Faculty in School ID: " . $user->faculty->school_id . "\n";
    }
} else {
    echo "User not found.\n";
}
