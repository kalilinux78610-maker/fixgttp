<?php

$modelsPath = __DIR__ . '/app/Models';
$files = glob($modelsPath . '/*.php');

$skip = ['AuditLog.php', 'Course.php', 'Module.php', 'Submodule.php', 'Notice.php', 'Certificate.php'];

foreach ($files as $file) {
    $basename = basename($file);
    if (in_array($basename, $skip)) {
        continue;
    }

    $content = file_get_contents($file);
    if (strpos($content, 'SoftDeletes') !== false) {
        continue; // Already has it
    }

    // Add use Illuminate\Database\Eloquent\SoftDeletes;
    if (strpos($content, 'use Illuminate\Database\Eloquent\Model;') !== false) {
        $content = str_replace(
            "use Illuminate\Database\Eloquent\Model;",
            "use Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\SoftDeletes;",
            $content
        );
    } else {
        // Find the namespace and put it after
        $content = preg_replace(
            '/(namespace App\\\\Models;)/',
            "$1\n\nuse Illuminate\Database\Eloquent\SoftDeletes;",
            $content
        );
    }

    // Add use SoftDeletes; inside class
    $content = preg_replace(
        '/(class [a-zA-Z0-9_]+ extends [^{]+\{)/',
        "$1\n    use SoftDeletes;\n",
        $content
    );

    // If it's a class with attributes like #[ObservedBy...] class User extends Authenticatable implements ... { use HasFactory... }
    // We can also try replacing `use HasFactory` with `use HasFactory, SoftDeletes`
    if (strpos($content, '    use SoftDeletes;') === false) {
         if (preg_match('/(use [a-zA-Z0-9_, ]+;)/', $content, $matches)) {
            // Find the first use trait statement inside the class block
            // This is brittle. Let's just insert it after the class declaration.
            if (preg_match('/(class\s+[a-zA-Z0-9_]+\s+(?:extends\s+[a-zA-Z0-9_\\]+\s+)?(?:implements\s+[a-zA-Z0-9_\\,\\s]+\s+)?\{)/', $content, $m)) {
                $content = str_replace($m[1], $m[1] . "\n    use SoftDeletes;\n", $content);
            }
         }
    }

    file_put_contents($file, $content);
    echo "Added SoftDeletes to $basename\n";
}
