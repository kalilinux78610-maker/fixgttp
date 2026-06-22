<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode([
    'user_phone' => App\Models\User::find(40)->phone,
    'faculty' => App\Models\Faculty::where('user_id', 40)->first()
], JSON_PRETTY_PRINT);
