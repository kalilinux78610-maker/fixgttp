<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$studentsCount = \App\Models\Student::where('school_id', 5)->count();
echo "Total students in school 5: " . $studentsCount . "\n";
