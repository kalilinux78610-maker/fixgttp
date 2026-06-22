<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$questions = \App\Models\McqQuestion::with('options')->get();
foreach($questions as $q) {
    echo "Question: {$q->id} - {$q->question_text} (Module: {$q->module_id}, Submodule: {$q->submodule_id})\n";
    foreach($q->options as $opt) {
        echo "  - Option: {$opt->id} - {$opt->option_text} (Correct: {$opt->is_correct})\n";
    }
}
