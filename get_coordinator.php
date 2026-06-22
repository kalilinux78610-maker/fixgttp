<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Search for 'coordinator', 'national_coordinator', etc.
$coordinator = \App\Models\User::whereHas('roles', function($q){ 
    $q->where('name', 'like', '%coordinator%'); 
})->first();

if ($coordinator) {
    echo "Coordinator Email: " . $coordinator->email . "\n";
    echo "Coordinator Name: " . $coordinator->name . "\n";
    echo "Role: " . $coordinator->roles->first()->name . "\n";
    
    // Reset password to 'password' just in case
    $coordinator->password = bcrypt('password');
    $coordinator->save();
    echo "Password reset to 'password' successfully.\n";
} else {
    echo "No coordinator account found in the database.\n";
}
