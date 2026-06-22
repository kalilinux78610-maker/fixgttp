<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$faculty = \App\Models\Faculty::where('is_active', true)->with('user')->first();
if ($faculty && $faculty->user) {
    $faculty->user->password = bcrypt('password');
    $faculty->user->save();
    echo "Faculty Email: " . $faculty->user->email . "\n";
    echo "Password: password\n";
    echo "Faculty Name: " . $faculty->user->name . "\n";
} else {
    echo "No active faculty found.\n";
}
