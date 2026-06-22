<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode([
    'user' => App\Models\User::first(),
    'student' => App\Models\Student::first(),
    'faculty' => App\Models\Faculty::first(),
    'school' => App\Models\School::first()
], JSON_PRETTY_PRINT);
