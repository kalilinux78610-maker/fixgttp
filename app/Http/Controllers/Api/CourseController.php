<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of published courses.
     */
    public function index()
    {
        $courses = Course::where('status', 'published')->get();
        
        $courses->transform(function ($course) {
            if ($course->cover_image) {
                $course->cover_image = asset('storage/' . $course->cover_image);
            }
            return $course;
        });

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Display the specified course with modules and criteria.
     */
    public function show($id)
    {
        $course = Course::with([
            'modules' => function($query) {
                $query->orderBy('order');
            },
            'modules.criterias',
            'modules.mcqQuestions.options'
        ])
        ->where('status', 'published')
        ->find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found or not published'
            ], 404);
        }

        if ($course->cover_image) {
            $course->cover_image = asset('storage/' . $course->cover_image);
        }

        foreach ($course->modules as $module) {
            if ($module->file_path) {
                $module->file_path = asset('storage/' . $module->file_path);
            }
            foreach ($module->mcqQuestions as $question) {
                if ($question->question_image) {
                    $question->question_image = asset('storage/' . $question->question_image);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Course details retrieved successfully',
            'data' => $course
        ]);
    }
}
