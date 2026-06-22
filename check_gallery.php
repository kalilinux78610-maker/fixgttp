<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$totalGallery = \App\Models\Event::all()->reduce(function ($carry, $event) {
    return $carry + count((array)$event->image);
}, 0);

echo "Total Gallery Images: " . $totalGallery . "\n";
