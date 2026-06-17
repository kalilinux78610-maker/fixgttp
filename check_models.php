<?php

$modelsPath = __DIR__ . '/app/Models';
$files = glob($modelsPath . '/*.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    if (strpos($content, '$fillable') === false && strpos($content, '$guarded') === false) {
        echo basename($file) . " missing \$fillable or \$guarded\n";
    }
    if (strpos($content, '$casts') === false) {
        echo basename($file) . " missing \$casts\n";
    }
}
