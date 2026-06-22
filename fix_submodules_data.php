<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Submodule;

// Fix video submodule
$video = Submodule::find(16);
if ($video) {
    $video->overview = 'Watch this video to understand the basics.';
    $video->external_url = 'https://www.w3schools.com/html/mov_bbb.mp4';
    $video->save();
    echo "Fixed video submodule 16\n";
}

// Fix quiz submodule
$quiz = Submodule::find(17);
if ($quiz) {
    $quiz->overview = 'Answer the questions to proceed.';
    $quiz->save();
    echo "Fixed quiz submodule 17\n";
}

// Fix assignment submodule
$assignment = Submodule::find(18);
if ($assignment) {
    $assignment->overview = 'Please upload your final report PDF here.';
    $assignment->save();
    echo "Fixed assignment submodule 18\n";
}
