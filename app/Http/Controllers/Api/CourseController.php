<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\CurriculumApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    /**
     * Display a listing of published courses.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            $perPage = min((int) $request->get('per_page', 20), 100);

            $coursesPaginator = Course::query()
                ->publishedForUser($user)
                ->when($user, fn($q) => $q->withExists(['enrolledUsers as is_enrolled' => fn($eq) => $eq->where('users.id', $user->id)]))
                ->withCount(['modules', 'submodules'])
                ->paginate($perPage);

            $userId = $user?->id;

            $transformedItems = collect($coursesPaginator->items())->map(function (Course $course) use ($userId) {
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
                    'is_enrollable' => $course->is_enrollable,
                    'is_enrolled' => (bool) ($course->is_enrolled ?? false),
                    'modules_count' => $course->modules_count,
                    'sessions_count' => $course->submodules_count,
                    'progress_percentage' => $userId ? $course->calculateProgress($userId) : 0,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Courses fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $coursesPaginator->currentPage(),
                    'last_page'    => $coursesPaginator->lastPage(),
                    'per_page'     => $coursesPaginator->perPage(),
                    'total'        => $coursesPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Display the specified course with modules, sessions (submodules), and criteria.
     */
    public function show(Request $request, $id): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            $course = Course::with(CurriculumApi::courseWithCurriculumRelations())
                ->when($user, fn($q) => $q->withExists(['enrolledUsers as is_enrolled' => fn($eq) => $eq->where('users.id', $user->id)]))
                ->where('status', 'published')
                ->find($id);

            if (! $course) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Course not found or not published',
                ], 404);
            }

            if (! $course->isAccessibleToUser($user)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You do not have access to this course',
                ], 403);
            }

            $userId = $user?->id;

            return response()->json([
                'status'  => true,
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
                    'is_enrollable' => $course->is_enrollable,
                    'is_enrolled' => (bool) ($course->is_enrolled ?? false),
                    'progress_percentage' => $userId ? $course->calculateProgress($userId) : 0,
                    'modules' => $course->modules
                        ->map(fn ($module) => CurriculumApi::module($module, $userId))
                        ->values(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course show failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Enroll the authenticated user into the specified course.
     */
    public function enroll(Request $request, $id): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (! $user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $course = Course::find($id);

            if (! $course || ! $course->is_enrollable || $course->status !== 'published') {
                return response()->json([
                    'status'  => false,
                    'message' => 'Course is not available for enrollment',
                ], 400);
            }

            if (! $course->isAccessibleToUser($user)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You do not have access to this course',
                ], 403);
            }

            $course->enrolledUsers()->syncWithoutDetaching([$user->id]);

            return response()->json([
                'status'  => true,
                'message' => 'Successfully enrolled in course',
                'data'    => null
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course enroll failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
