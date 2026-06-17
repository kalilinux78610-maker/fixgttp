<?php

$modelsPath = __DIR__ . '/app/Models';
$files = [
    'Attendance.php', 'EventMedia.php', 'Homework.php', 'McqAttempt.php',
    'McqOption.php', 'McqQuestion.php', 'ModuleCriteria.php', 'SchoolClass.php',
    'Setting.php', 'StudentProgress.php'
];

foreach ($files as $file) {
    $path = $modelsPath . '/' . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        // simple injection
        if (strpos($content, '$casts') === false) {
            $content = preg_replace(
                '/(protected \$fillable = \[[^\]]*\];)/',
                "$1\n\n    protected \$casts = [];\n",
                $content
            );
            file_put_contents($path, $content);
            echo "Added \$casts to $file\n";
        }
    }
}
