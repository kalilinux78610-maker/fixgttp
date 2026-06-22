<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::where('email', 'like', '%student%')->get(['id', 'email', 'name']);
echo json_encode($users->toArray(), JSON_PRETTY_PRINT);
