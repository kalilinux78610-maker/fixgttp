<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$roles = ['student', 'faculty', 'principal', 'national coordinator', 'super admin', 'superadmin', 'admin'];

echo "----------------------------------------\n";
echo "🔐 TEST ACCOUNTS FOR E2E TESTING\n";
echo "----------------------------------------\n";
echo "Password for ALL accounts below is: password123\n\n";

foreach ($roles as $roleName) {
    // Find the first user with this role
    $user = User::whereHas('roles', function($q) use ($roleName) {
        $q->where('name', $roleName);
    })->first();

    if ($user) {
        // Reset their password to 'password123' so the user can easily log in
        $user->password = Hash::make('password123');
        $user->save();
        
        $roleDisplay = ucwords($roleName);
        echo str_pad("[$roleDisplay]", 25) . " Email: {$user->email}\n";
    } else {
        echo "[$roleName] - No user found for this role!\n";
    }
}
echo "----------------------------------------\n";
