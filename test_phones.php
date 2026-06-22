<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode(App\Models\User::whereNotNull('phone')->select('id', 'name', 'phone')->limit(5)->get(), JSON_PRETTY_PRINT);
