<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\User;

$user = User::where('email', 'shweta_ynr2003@yahoo.co.in')->first();
auth()->login($user);

$course = Course::with(['modules.submodules', 'modules.mcqQuestions.options'])->find(11);

if (!$course) {
    echo "Course 11 not found\n";
    exit;
}

foreach ($course->modules as $m) {
    echo "Module ID: {$m->id} | Title: {$m->title}\n";
    echo "  Submodules count: " . $m->submodules->count() . "\n";
    foreach ($m->submodules as $s) {
        echo "    Submodule ID: {$s->id} | Title: {$s->title}\n";
    }
}
