<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\CurriculumApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of published courses.
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth('api')->user();

        $courses = Course::query()
            ->publishedForUser($user)
            ->withCount(['modules', 'submodules'])
            ->get();

        $userId = $user?->id;

        $courses->transform(function (Course $course) use ($userId) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'cover_image' => CurriculumApi::storageUrl($course->cover_image),
                'course_details_pdf' => CurriculumApi::storageUrl($course->course_details_pdf),
                'start_date' => $course->start_date,
                'end_date' => $course->end_date,
                'enrollment_type' => $course->enrollment_type,
                'status' => $course->status,
                'modules_count' => $course->modules_count,
                'sessions_count' => $course->submodules_count,
                'progress_percentage' => $userId ? $course->calculateProgress($userId) : 0,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $courses,
        ]);
    }

    /**
     * Display the specified course with modules, sessions (submodules), and criteria.
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = auth('api')->user();

        $course = Course::with(CurriculumApi::courseWithCurriculumRelations())
            ->where('status', 'published')
            ->find($id);

        if (! $course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found or not published',
            ], 404);
        }

        if (! $course->isAccessibleToUser($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course',
            ], 403);
        }

        $userId = $user?->id;

        return response()->json([
            'success' => true,
            'message' => 'Course details retrieved successfully',
            'data' => [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'cover_image' => CurriculumApi::storageUrl($course->cover_image),
                'course_details_pdf' => CurriculumApi::storageUrl($course->course_details_pdf),
                'start_date' => $course->start_date,
                'end_date' => $course->end_date,
                'enrollment_type' => $course->enrollment_type,
                'status' => $course->status,
                'progress_percentage' => $userId ? $course->calculateProgress($userId) : 0,
                'modules' => $course->modules
                    ->map(fn ($module) => CurriculumApi::module($module, $userId))
                    ->values(),
            ],
        ]);
    }
}
