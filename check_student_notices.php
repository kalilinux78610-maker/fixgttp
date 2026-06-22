<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Notice;
use App\Models\User;

$notices = Notice::all();
foreach ($notices as $n) {
    $targetClass = json_encode($n->target_class);
    $schoolIds = json_encode($n->school_ids);
    echo "ID: {$n->id} | School_id: {$n->school_id} | School_ids: {$schoolIds} | Target_class: {$targetClass} | Expires: {$n->expires_at}\n";
}

$user = User::where('email', 'shweta_ynr2003@yahoo.co.in')->first();
$student = $user->student;
echo "Student School ID: {$student->school_id} | Institute: {$student->institute} | Class: " . ($student->schoolClass ? $student->schoolClass->name : 'null') . " | Section: {$student->section}\n";

$query = Notice::with('createdBy:id,name')->published()->forStudent($student);
echo "SQL: " . $query->toSql() . "\n";
echo "Bindings: " . json_encode($query->getBindings()) . "\n";

$notices = $query->get();
echo "Notices for student: " . $notices->count() . "\n";
foreach ($notices as $n) {
    echo "Matched Notice ID: {$n->id}\n";
}
