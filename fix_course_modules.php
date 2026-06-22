<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Module;

$modules = Module::where('course_id', 11)->get();
foreach ($modules as $m) {
    $m->use_submodules = true;
    $m->save();
    echo "Module ID {$m->id} updated use_submodules to true.\n";
}
