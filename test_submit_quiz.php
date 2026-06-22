<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$submodule = \App\Models\Submodule::find(17);
$module = $submodule->module;
$courseId = $module->course_id;

$request = \Illuminate\Http\Request::create("/api/courses/{$courseId}/modules/{$module->id}/submodules/{$submodule->id}/quiz/submit", 'POST', [
    'score_percentage' => 100,
    'passed' => true,
]);

// login as student
$user = \App\Models\User::whereHas('student')->first();
auth('api')->login($user);

$response = app()->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . $response->getContent() . "\n";
