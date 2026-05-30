<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Temporary storage (fast local writes during HTTP / Filament save)
    |--------------------------------------------------------------------------
    */
    'temp_disk' => env('IMAGE_UPLOAD_TEMP_DISK', 'public'),
    'temp_directory' => 'temp-uploads',
    'temp_path_prefix' => 'temp-uploads/',

    /*
    |--------------------------------------------------------------------------
    | Permanent storage (processed files; set to s3 in production if needed)
    |--------------------------------------------------------------------------
    */
    'final_disk' => env('IMAGE_UPLOAD_FINAL_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Model columns that use async image processing after save
    |--------------------------------------------------------------------------
    */
    'models' => [
        \App\Models\Event::class => [
            'image' => ['directory' => 'events'],
        ],
        \App\Models\Student::class => [
            'image' => ['directory' => 'student-images'],
        ],
        \App\Models\Faculty::class => [
            'image' => ['directory' => 'faculty-images'],
        ],
    ],

];
