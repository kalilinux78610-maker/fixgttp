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
    public function index(Request $request)
    {
        $user = auth('api')->user();
        
        $query = Course::where('status', 'published');
        
        if ($user) {
            $query->where(function($q) use ($user) {
                $q->where('enrollment_type', 'open')
                  ->orWhere(function($sq) use ($user) {
                      $sq->where('enrollment_type', 'invite')
                        ->where('school_id', $user->school_id);
                  });
            });
        } else {
            $query->where('enrollment_type', 'open');
        }

        $courses = $query->get();
        
        $courses->transform(function ($course) {
            if ($course->cover_image) {
                $course->cover_image = asset('storage/' . $course->cover_image);
            }
            if ($course->course_details_pdf) {
                $course->course_details_pdf = asset('storage/' . $course->course_details_pdf);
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
    public function show(Request $request, $id)
    {
        $user = auth('api')->user();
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
        if ($course->course_details_pdf) {
            $course->course_details_pdf = asset('storage/' . $course->course_details_pdf);
        }

        foreach ($course->modules as $module) {
            if ($module->file_path) {
                $module->file_path = asset('storage/' . $module->file_path);
            }
            
            // Add completion status if user is authenticated
            if ($user) {
                $module->is_completed = $module->isCompletedByUser($user->id);
            } else {
                $module->is_completed = false;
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
