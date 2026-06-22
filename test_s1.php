<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo App\Models\Student::where('school_id', 1)->count(); 
echo ' | '; 
echo App\Models\Student::where('school_id', 1)->withTrashed()->count();
