<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Notice;

$notices = Notice::all();
echo "Total notices: " . $notices->count() . "\n";
foreach ($notices as $notice) {
    echo "ID: {$notice->id} | Title: {$notice->title} | Target: {$notice->target_role}\n";
}
