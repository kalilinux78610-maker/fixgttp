<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$s = App\Models\Student::with('user')->find(5);
echo json_encode(['phone' => $s->user?->phone, 'mobile_number' => $s->mobile_number], JSON_PRETTY_PRINT);
