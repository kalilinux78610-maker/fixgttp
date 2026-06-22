<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo App\Models\User::where('email', 'kalilinux78610@gmail.com')->with('faculty')->first()->toJson(JSON_PRETTY_PRINT);
