<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$facUser = \App\Models\User::where('email', 'fac1@gmail.com')->first();
auth('api')->setUser($facUser);

// Replicate the exact query from StudentController@index
$studentsPaginator = \App\Models\Student::with([
        'user:id,name,email,phone,avatar',
        'schoolClass:id,name,section',
        'school:id,name,institute',
    ])
    ->where('is_active', true)
    ->orderBy('roll_number')
    ->paginate(20);

$transformedItems = collect($studentsPaginator->items())->map(function ($s) {
    return [
        'email' => $s->user?->email,
        'progress_percentage' => $s->calculateOverallProgress(),
    ];
});

echo json_encode($transformedItems->where('email', 'semsurti4307@gmail.com')->values(), JSON_PRETTY_PRINT);
