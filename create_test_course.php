<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\Module;
use App\Models\Submodule;

DB::beginTransaction();
try {
    // 1. Create a Test Course
    $course = Course::create([
        'title' => 'Full Flow Test Course',
        'description' => 'A complete course to test enrollment, reading, quizzes, and assignment submissions.',
        'content' => 'This course contains two modules. One with a quiz and one with an assignment.',
        'cover_image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=600&auto=format&fit=crop',
        'status' => 'published',
        'is_featured' => true,
    ]);

    // 2. Create Module 1 (Content + Quiz)
    $module1 = Module::create([
        'course_id' => $course->id,
        'title' => 'Module 1: Basics & Quiz',
        'description' => 'Read the material and pass the quiz.',
        'order' => 1,
        'is_active' => true,
    ]);

    Submodule::create([
        'module_id' => $module1->id,
        'title' => 'Introduction Video',
        'content' => 'Watch this video to understand the basics.',
        'type' => 'video',
        'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
        'order' => 1,
        'is_active' => true,
    ]);

    Submodule::create([
        'module_id' => $module1->id,
        'title' => 'Module 1 Assessment',
        'content' => 'Answer the questions to proceed.',
        'type' => 'quiz',
        'order' => 2,
        'is_active' => true,
        // Assuming some generic config if needed
    ]);

    // 3. Create Module 2 (Assignment)
    $module2 = Module::create([
        'course_id' => $course->id,
        'title' => 'Module 2: Practical Assignment',
        'description' => 'Upload a document to prove your skills.',
        'order' => 2,
        'is_active' => true,
    ]);

    Submodule::create([
        'module_id' => $module2->id,
        'title' => 'Final Assignment Submission',
        'content' => 'Please upload your final report PDF here.',
        'type' => 'assignment',
        'order' => 1,
        'is_active' => true,
    ]);

    DB::commit();
    echo "Successfully created test course ID: " . $course->id . "\n";
} catch (\Exception $e) {
    DB::rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
