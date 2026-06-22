<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$student = App\Models\Student::with('user')->where('mobile_number', '8320635385')->first();
echo json_encode($student, JSON_PRETTY_PRINT);
