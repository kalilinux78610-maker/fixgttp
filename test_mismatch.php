<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$schools = App\Models\School::all();

foreach ($schools as $school) {
    $dashboardCount = App\Models\Student::where('school_id', $school->id)->count();
    
    $apiStudents = App\Models\Student::with('user')
        ->where('school_id', $school->id)
        ->where('is_active', true)
        ->get();
        
    $flutterCount = 0;
    foreach ($apiStudents as $student) {
        $name = strtolower($student->user->name ?? '');
        $email = strtolower($student->user->email ?? '');
        
        $isDummy = ($name == 'dummy' || $name == 'mock' || $name == 'test' || $name == 'test student' ||
            $email == 'dummy@dummy.com' || $email == 'test@test.com');
            
        if (!$isDummy) {
            $flutterCount++;
        }
    }
    
    if ($dashboardCount != $flutterCount) {
        echo "School ID: {$school->id}, Dashboard: {$dashboardCount}, Flutter: {$flutterCount}\n";
    }
}
