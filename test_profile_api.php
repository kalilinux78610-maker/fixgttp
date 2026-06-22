<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::find(40);
auth('api')->login($user);

$controller = new App\Http\Controllers\Api\AuthController();
$response = $controller->profile();

echo json_encode(json_decode($response->getContent()), JSON_PRETTY_PRINT);
