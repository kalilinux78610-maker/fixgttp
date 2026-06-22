<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$coordinator = \App\Models\User::where('email', 'dojit98673@aspensif.com')->first();
if ($coordinator) {
    echo "Coordinator: " . $coordinator->name . "\n";
    // Check what schools are assigned to them
    // It might be via a Pivot table or foreign key
    if (method_exists($coordinator, 'schools')) {
        $schools = $coordinator->schools;
        echo "Schools assigned directly: " . $schools->count() . "\n";
    }
    
    // Check if there is a Coordinator model
    if (class_exists(\App\Models\Coordinator::class)) {
        $coordRecord = \App\Models\Coordinator::where('user_id', $coordinator->id)->first();
        if ($coordRecord) {
            echo "Coordinator record found.\n";
            echo "Has assigned school? " . ($coordRecord->school_id ?? 'No') . "\n";
        }
    }
}
