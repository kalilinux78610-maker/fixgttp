<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Notice;

$notices = Notice::all();
echo "Total DB Notices: " . $notices->count() . "\n";
foreach ($notices as $notice) {
    echo "ID: {$notice->id} | Title: {$notice->title} | Status: {$notice->status} | Target: {$notice->target_audience} | Published: " . ($notice->publish_at ? $notice->publish_at : 'null') . "\n";
}
