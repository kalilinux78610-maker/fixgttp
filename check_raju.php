<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$principal = \App\Models\User::where('email', 'raju@gmail.com')->first();
if ($principal) {
    echo "Principal Name: " . $principal->name . "\n";
    echo "Institute: " . $principal->institute . "\n";
    echo "School ID: " . $principal->school_id . "\n";
    
    // Let's also check if he has a principal record in any table
    $principalRecord = \App\Models\Principal::where('user_id', $principal->id)->first();
    if ($principalRecord) {
        echo "Principal Record found: School ID = " . $principalRecord->school_id . "\n";
    } else {
        echo "No Principal Record found.\n";
    }
}
