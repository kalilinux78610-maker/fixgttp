<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$perPage = 100;
$studentsPaginator = App\Models\Student::with([
        'user:id,name,email,phone,avatar',
        'schoolClass:id,name,section',
        'school:id,name,institute',
    ])
    ->where('is_active', true)
    ->orderBy('roll_number')
    ->paginate($perPage);

$transformedItems = collect($studentsPaginator->items())->map(function ($s) {
    return [
        'id' => $s->id,
        'name' => $s->user?->name,
        'email' => $s->user?->email,
        'school_id' => $s->school_id,
        'institute_name' => $s->school?->name,
    ];
});

echo json_encode($transformedItems);
