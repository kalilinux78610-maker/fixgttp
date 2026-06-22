<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$principal = \App\Models\User::where('email', 'raju@gmail.com')->first();
if ($principal) {
    echo "Principal Email: " . $principal->email . "\n";
    echo "Is Active: " . ($principal->status ?? 'Not a column') . "\n";
    
    // Reset password to 'password' just in case
    $principal->password = bcrypt('password');
    $principal->save();
    echo "Password reset to 'password' successfully.\n";
} else {
    echo "No principal account found.\n";
}
