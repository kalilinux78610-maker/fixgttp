<?php

$modelsPath = __DIR__ . '/app/Models';
$files = ['User.php', 'Student.php', 'School.php', 'Faculty.php'];

$scopeCode = <<<PHP

    /**
     * Scope a query to only include active models.
     */
    public function scopeActive(\$query)
    {
        return \$query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive models.
     */
    public function scopeInactive(\$query)
    {
        return \$query->where('is_active', false);
    }
}
PHP;

foreach ($files as $file) {
    $path = $modelsPath . '/' . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        if (strpos($content, 'scopeActive') === false) {
            // Replace the last closing brace with the scope code
            $content = preg_replace('/}\s*$/', $scopeCode, $content);
            file_put_contents($path, $content);
            echo "Added scopes to $file\n";
        }
    }
}
