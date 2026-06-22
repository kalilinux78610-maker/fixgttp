<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Http\Request;

$user = User::where('email', 'shweta_ynr2003@yahoo.co.in')->first();
auth()->login($user);

$controller = new \App\Http\Controllers\Api\CourseController();
$req = new \Illuminate\Http\Request();
$response = $controller->show($req, 11);
echo "Response: " . json_encode($response->getData(), JSON_PRETTY_PRINT) . "\n";
