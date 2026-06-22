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

    /**
     * Mark a session (submodule) as instantly complete for the authenticated student.
     */
    public function completeSubmodule(Request $request, $courseId, $moduleId, $submoduleId): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            if (! $user->isStudentAccount() && ! $user->canReviewStudentSubmissions()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only student accounts can complete sessions.',
                ], 403);
            }

            $course = Course::find($courseId);
            if (! $course || ! $course->isAccessibleToUser($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to this course.',
                ], 403);
            }

            $module = \App\Models\Module::find($moduleId);
            if (! $module || (int) $module->course_id !== (int) $courseId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Module not found or does not belong to this course.',
                ], 404);
            }

            $submodule = \App\Models\Submodule::find($submoduleId);
            if (! $submodule || (int) $submodule->module_id !== (int) $moduleId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session not found or does not belong to this module.',
                ], 404);
            }

            $submission = \App\Models\StudentProgress::query()
                ->where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->where('module_id', $moduleId)
                ->where('submodule_id', $submoduleId)
                ->first();

            if ($submission && $submission->status === 'approved') {
                return response()->json([
                    'success' => true,
                    'message' => 'Session is already marked as complete.',
                ], 200);
            }

            $isPending = false;
            $type = strtolower($submodule->type ?? '');
            if ($submodule->requires_proof_upload || str_contains($type, 'assignment') || str_contains($type, 'report upload') || str_contains($type, 'submission')) {
                $isPending = true;
            }

            $attributes = [
                'user_id'         => $user->id,
                'course_id'       => $courseId,
                'module_id'       => $moduleId,
                'submodule_id'    => $submoduleId,
                'status'          => $isPending ? 'pending' : 'approved',
                'submitted_at'    => now(),
                'reviewed_at'     => $isPending ? null : now(),
            ];

            if ($request->has('activityTitle')) {
                $attributes['admin_note'] = $request->input('activityTitle'); // Using admin_note or submitted_value for tracking
            }

            if ($submission) {
                $submission->update($attributes);
            } else {
                \App\Models\StudentProgress::create($attributes);
            }

            return response()->json([
                'success' => true,
                'message' => 'Session successfully marked as complete.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course completeSubmodule failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Submit a module or submodule quiz.
     */
    public function submitQuiz(Request $request, $courseId, $moduleId, $submoduleId = null): JsonResponse
    {
        try {
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                ], 403);
            }

            $course = Course::find($courseId);
            if (! $course || ! $course->isAccessibleToUser($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to this course.',
                ], 403);
            }

            $module = \App\Models\Module::find($moduleId);
            if (! $module || (int) $module->course_id !== (int) $courseId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Module not found or does not belong to this course.',
                ], 404);
            }

            if ($submoduleId) {
                $submodule = \App\Models\Submodule::find($submoduleId);
                if (! $submodule || (int) $submodule->module_id !== (int) $moduleId) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Session not found or does not belong to this module.',
                    ], 404);
                }
            }

            $passed = filter_var($request->input('passed'), FILTER_VALIDATE_BOOLEAN);
            $score = $request->input('score_percentage');

            $attributes = [
                'user_id'         => $user->id,
                'course_id'       => $courseId,
                'module_id'       => $moduleId,
                'submodule_id'    => $submoduleId,
                'status'          => $passed ? 'approved' : 'rejected',
                'submitted_value' => 'Quiz Score: ' . $score . '%',
                'submitted_at'    => now(),
                'reviewed_at'     => now(),
            ];

            $query = \App\Models\StudentProgress::query()
                ->where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->where('module_id', $moduleId);
            
            if ($submoduleId) {
                $query->where('submodule_id', $submoduleId);
            } else {
                $query->whereNull('submodule_id');
            }

            $submission = $query->first();

            if ($submission) {
                $submission->update($attributes);
            } else {
                \App\Models\StudentProgress::create($attributes);
            }

            return response()->json([
                'success' => true,
                'message' => 'Quiz submitted successfully.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course submitQuiz failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Get students enrolled in a course.
     */
    public function courseStudents(Request $request, $id): JsonResponse
    {
        try {
            $user = auth('api')->user();
            $course = Course::findOrFail($id);

            $userIds = $course->enrolledUsers()->pluck('users.id');
            
            $students = \App\Models\Student::with(['user', 'school', 'schoolClass'])
                ->whereIn('user_id', $userIds)
                ->when($user->hasRole('Principal', 'web') || $user->hasRole('Faculty', 'web'), function($q) use ($user) {
                    return $q->where('school_id', $user->school_id);
                })
                ->get();
            
            $data = $students->map(function ($student) use ($course) {
                return [
                    'id'               => $student->id,
                    'student_id'       => $student->id,
                    'name'             => $student->user?->name,
                    'email'            => $student->user?->email,
                    'roll_no'          => $student->roll_number,
                    'roll_number'      => $student->roll_number,
                    'admission_number' => $student->admission_number,
                    'school_name'      => $student->school?->name,
                    'class'            => $student->schoolClass?->name,
                    'class_name'       => $student->schoolClass?->name,
                    'image'            => $student->image ? asset('storage/' . $student->image) : null,
                    'progress_percent' => round($course->calculateProgress($student->user_id)),
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Enrolled students fetched successfully.',
                'data'    => $data,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Course students fetch failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
