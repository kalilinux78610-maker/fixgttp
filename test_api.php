<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::find(6);
auth('api')->login($user);
$request = Illuminate\Http\Request::create('/api/students', 'GET', ['per_page' => 100]);
$response = app()->handle($request);
echo $response->getContent();
