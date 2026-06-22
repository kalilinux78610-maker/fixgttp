<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::whereHas('roles', function($q) {
    $q->where('name', 'National Coordinator');
})->first();

if (!$user) {
    echo "No national coordinator found.\n";
    exit;
}

echo "Testing canReviewStudentSubmissions for User ID: {$user->id} Role: {$user->role}\n";
echo "Result: " . ($user->canReviewStudentSubmissions() ? "Yes" : "No") . "\n";
