<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$school7 = \App\Models\School::find(7);

$principal = \App\Models\User::where('email', 'raju@gmail.com')->first();
if ($principal && $school7) {
    $principal->school_id = 7;
    $principal->institute = $school7->institute; // or $school7->name depending on what the app checks
    $principal->save();
    echo "Principal moved to school 7. Institute name: " . $school7->institute . "\n";
} else {
    echo "Principal or School 7 not found.\n";
}
