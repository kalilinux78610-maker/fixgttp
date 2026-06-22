<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$coordinator = \App\Models\User::where('email', 'dojit98673@aspensif.com')->first();
$school7 = \App\Models\School::find(7);

if ($coordinator && $school7) {
    if (method_exists($school7, 'nationalCoordinators')) {
        // Attach the coordinator to school 7
        if (!$school7->nationalCoordinators->contains($coordinator->id)) {
            $school7->nationalCoordinators()->attach($coordinator->id);
            echo "Successfully attached National Coordinator to School 7.\n";
        } else {
            echo "Coordinator is already attached to School 7.\n";
        }
    } else {
        echo "The method nationalCoordinators does not exist on School model.\n";
    }
} else {
    echo "Coordinator or School not found.\n";
}
