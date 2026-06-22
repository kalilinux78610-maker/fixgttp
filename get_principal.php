<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$principal = \App\Models\User::whereHas('roles', function($q){ $q->where('name', 'principal'); })->first();
if ($principal) {
    echo "Principal Email: " . $principal->email . "\n";
    echo "Principal Name: " . $principal->name . "\n";
    echo "Password: password\n"; // Assuming default password is 'password' like others
} else {
    echo "No principal account found.\n";
}
