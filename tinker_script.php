<?php
$models = ['School', 'Faculty', 'Student', 'SchoolClass', 'Course', 'Module', 'Submodule', 'Event', 'Notice', 'Schedule'];
foreach ($models as $m) {
    $class = 'App\Models\\' . $m;
    if (class_exists($class)) {
        echo $m . ': ' . implode(', ', (new $class)->getFillable()) . "\n";
    }
}
