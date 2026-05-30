<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\CurriculumApi;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of published courses.
     */
    public function index(Request $request)
    {
        $user = auth('api')->user();

        $query = Course::query()->where('status', 'published');

        if ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('enrollment_type', 'open')
                    ->orWhere(function ($sq) use ($user) {
                        $sq->where('enrollment_type', 'invite')
                            ->whereHas('institutes', fn ($iq) => $iq->where('schools.id', $user->school_id));
                    });
            });
        } else {
            $query->where('enrollment_type', 'open');
        }

        $courses = $query
            ->withCount(['modules', 'submodules'])
            ->get();

        $courses->transform(function (Course $course) {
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
    public function show(Request $request, $id)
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
