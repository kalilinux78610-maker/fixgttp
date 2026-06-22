<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::find(62);
$courses = App\Models\Course::all();
foreach ($courses as $course) {
    if ($course->id == 7) {
        echo "====================================\n";
        echo "Course ID: " . $course->id . " | Title: " . $course->title . "\n";
        echo "Progress: " . $course->calculateProgress($user->id) . "\n";
        $modules = $course->modules()->with('submodules')->get();
        foreach ($modules as $module) {
            echo "  Module ID: " . $module->id . " | usesSubmodules: " . ($module->usesSubmodules() ? 'yes' : 'no') . "\n";
            if ($module->usesSubmodules()) {
                $submodules = $module->submodules;
                foreach ($submodules as $submodule) {
                    echo "    Submodule ID: " . $submodule->id . " - isCompletedByUser: " . ($submodule->isCompletedByUser($user->id) ? 'true' : 'false') . "\n";
                }
            } else {
                echo "  Module isCompletedByUser: " . ($module->isCompletedByUser($user->id) ? 'true' : 'false') . "\n";
            }
        }
    }
}
