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

echo "Testing pending submissions for user ID: {$user->id}\n";
// mimic the request
auth('api')->setUser($user);

$request = \Illuminate\Http\Request::create('/api/admin/submissions/pending', 'GET', ['courseId' => 9]);
$response = app()->handle($request);

echo "Status: " . $response->status() . "\n";
echo "Response: " . $response->getContent() . "\n";
