<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\Submodule;
use App\Models\User;
use App\Models\AuditLog;
use App\Support\CurriculumApi;
use App\Http\Requests\Api\SubmitProgressRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Student: own progress only (no studentId).
     * Staff: requires studentId for another student.
     */
    public function getStudentProgress(Request $request, $studentId = null): JsonResponse
    {
        $studentId = $studentId ?? $request->query('studentId');
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (! $user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $student = $this->resolveStudentForReport($user, $studentId);
            if ($student instanceof JsonResponse) {
                return $student;
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $coursesPaginator = Course::query()
                ->visibleInStudentReport($student)
                ->withCurriculum()
                ->paginate($perPage);

            $userId = $student->user_id;

            $transformedCourses = collect($coursesPaginator->items())->map(function (Course $course) use ($userId) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'progress_percentage' => $course->calculateProgress($userId),
                    'modules' => $course->modules
                        ->map(fn ($module) => CurriculumApi::module($module, $userId))
                        ->values(),
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Progress report retrieved successfully',
                'data' => [
                    'student' => [
                        'id'               => $student->id,
                        'name'             => $student->user?->name,
                        'image'            => CurriculumApi::storageUrl($student->image),
                        'institute_type'   => $student->institute,
                        'school_name'      => $student->school?->name,
                        'roll_number'      => $student->roll_number,
                        'admission_number' => $student->admission_number,
                        'class'            => $student->schoolClass?->name,
                        'section'          => $student->section,
                        'program'          => $student->program,
                        'department'       => $student->department,
                        'semester'         => $student->semester,
                        'academic_year'    => '2024-25',
                    ],
                    'courses'      => $transformedCourses,
                    'courses_meta' => [
                        'current_page' => $coursesPaginator->currentPage(),
                        'last_page'    => $coursesPaginator->lastPage(),
                        'per_page'     => $coursesPaginator->perPage(),
                        'total'        => $coursesPaginator->total(),
                    ],
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('getStudentProgress failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Mobile app: student submits work for a unit or session (own account only).
     */
    public function submitProgress(SubmitProgressRequest $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (! $user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            if (! $user->isStudentAccount() && ! $user->canReviewStudentSubmissions()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only student accounts can submit progress.',
                ], 403);
            }

            $validated = $request->validated();

            $module = Module::query()->find($validated['module_id']);
            if (! $module || (int) $module->course_id !== (int) $validated['course_id']) {
                return response()->json([
                    'status'  => false,
                    'message' => 'The module does not belong to this course.',
                ], 422);
            }

            if ($module->usesSubmodules()) {
                if (empty($validated['submodule_id'])) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'A session is required for units that use sessions.',
                    ], 422);
                }
            } elseif (! empty($validated['submodule_id'])) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Standalone units cannot include a session id.',
                ], 422);
            }

            if (! empty($validated['submodule_id'])) {
                $submodule = Submodule::query()->find($validated['submodule_id']);
                if (! $submodule || (int) $submodule->module_id !== (int) $module->id) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'The session does not belong to this unit.',
                    ], 422);
                }
            }

            if ($module->criterias()->exists() && empty($validated['criteria_id'])) {
                return response()->json([
                    'status'  => false,
                    'message' => 'A grading criterion is required for this unit.',
                ], 422);
            }

            $submission = $this->findExistingSubmission($user->id, $validated);

            if ($submission && $submission->status === 'approved') {
                return response()->json([
                    'status'  => false,
                    'message' => 'This submission is already approved and cannot be changed.',
                ], 422);
            }

            $filePath = $submission?->file_path;
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('student-progress', 'public');
            }

            $attributes = [
                'user_id'         => $user->id,
                'course_id'       => $validated['course_id'],
                'module_id'       => $validated['module_id'],
                'submodule_id'    => $validated['submodule_id'] ?? null,
                'criteria_id'     => $validated['criteria_id'] ?? null,
                'submitted_value' => $validated['submitted_value'] ?? null,
                'file_path'       => $filePath,
                'status'          => 'submitted',
                'submitted_at'    => now(),
            ];

            if ($submission) {
                if ($submission->file_path && $filePath !== $submission->file_path) {
                    Storage::disk('public')->delete($submission->file_path);
                }
                $submission->update($attributes);
            } else {
                $submission = StudentProgress::query()->create($attributes);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Progress submitted successfully',
                'data'    => CurriculumApi::submission($submission->fresh()),
            ], 201);

        } catch (\Exception $e) {
            \Log::error('submitProgress failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Staff only: approve a submission (Coordinator, Admin, or Super Admin).
     */
    public function approveSubmission(Request $request, $submissionId): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            
            // Shared pool authorization: Coordinators and Admins share the same power here
            if (! $user?->canReviewStudentSubmissions()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not allowed to approve submissions.',
                ], 403);
            }

            DB::beginTransaction();

            // Lock row for update to prevent race conditions from concurrent staff clicks
            $submission = StudentProgress::query()->lockForUpdate()->find($submissionId);

            if (! $submission) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Submission not found'], 404);
            }

            $oldStatus = $submission->status;

            // Finalize as approved
            $submission->update([
                'status'      => 'approved',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
            ]);

            // Track who approved it
            AuditLog::create([
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'event'      => 'approved_submission',
                'model_type' => StudentProgress::class,
                'model_id'   => $submission->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => 'approved'],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Submission status updated to approved',
                'data'    => CurriculumApi::submission($submission->fresh()),
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('approveSubmission failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Staff only: get pending submissions for a course.
     */
    public function getPendingSubmissions(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (! $user?->canReviewStudentSubmissions()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not allowed to view pending submissions.',
                ], 403);
            }

            $courseId = $request->query('courseId');
            if (! $courseId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'courseId parameter is required.',
                ], 422);
            }

            $query = StudentProgress::with(['user.student'])
                ->where('course_id', $courseId)
                ->whereIn('status', ['submitted', 'pending']);

            $isAdmin = $user->hasRole('Super Admin', 'web') || $user->hasRole('Super Admin', 'api') ||
                       $user->hasRole('Admin', 'web') || $user->hasRole('Admin', 'api');

            if ($user->hasRole('National Coordinator', 'web') || $user->hasRole('National Coordinator', 'api')) {
                $query->whereHas('user.student.school.nationalCoordinators', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                });
            } elseif (!$isAdmin) {
                $schoolId = $user->school_id ?? ($user->faculty ? $user->faculty->school_id : null);
                if ($schoolId) {
                    $query->whereHas('user.student', function ($q) use ($schoolId) {
                        $q->where('school_id', $schoolId);
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            }

            $submissions = $query->get();

            $data = $submissions->map(function ($sub) {
                return [
                    'id'           => $sub->id,
                    'course_id'    => $sub->course_id,
                    'module_id'    => $sub->module_id,
                    'submodule_id' => $sub->submodule_id,
                    'student_id'   => $sub->user?->student?->roll_number ?? $sub->user?->student?->admission_number ?? (string)$sub->user_id,
                    'student_name' => $sub->user?->name,
                    'status'       => 'pending',
                    'file_url'     => $sub->file_path ? asset('storage/' . $sub->file_path) : null,
                    'submitted_at' => $sub->submitted_at,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Pending submissions fetched successfully.',
                'data'    => $data,
            ], 200);

        } catch (\Exception $e) {
            \Log::error('getPendingSubmissions failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * Staff only: reject a submission (Coordinator, Admin, or Super Admin).
     */
    public function rejectSubmission(Request $request, $submissionId): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            
            if (! $user?->canReviewStudentSubmissions()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not allowed to reject submissions.',
                ], 403);
            }

            DB::beginTransaction();

            $submission = StudentProgress::query()->lockForUpdate()->find($submissionId);

            if (! $submission) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Submission not found'], 404);
            }

            $oldStatus = $submission->status;

            // Finalize as rejected
            $submission->update([
                'status'      => 'rejected',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
            ]);

            // Track who rejected it
            AuditLog::create([
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'event'      => 'rejected_submission',
                'model_type' => StudentProgress::class,
                'model_id'   => $submission->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => 'rejected'],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Submission rejected successfully',
                'data'    => CurriculumApi::submission($submission->fresh()),
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('rejectSubmission failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    /**
     * @return Student|JsonResponse
     */
    protected function resolveStudentForReport(User $user, $studentId = null)
    {
        if ($user->isStudentAccount()) {
            $own = $user->student()->with(['user', 'school', 'schoolClass'])->first();

            if (! $own) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Student profile not found for this account.',
                ], 404);
            }

            if ($studentId !== null && (int) $studentId !== (int) $own->id) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You can only view your own progress.',
                ], 403);
            }

            return $own;
        }

        if (! $user->canReviewStudentSubmissions()) {
            return response()->json([
                'status'  => false,
                'message' => 'You are not allowed to view student progress reports.',
            ], 403);
        }

        if ($studentId === null) {
            return response()->json([
                'status'  => false,
                'message' => 'Student id is required.',
            ], 422);
        }

        $student = Student::with(['user', 'school', 'schoolClass'])->find($studentId);

        if (! $student) {
            return response()->json(['status' => false, 'message' => 'Student not found'], 404);
        }

        $isAdmin = $user->hasRole('Super Admin', 'web') || $user->hasRole('Super Admin', 'api') ||
                   $user->hasRole('Admin', 'web') || $user->hasRole('Admin', 'api');

        $isCoordinator = false;
        if ($user->hasRole('National Coordinator', 'web') || $user->hasRole('National Coordinator', 'api')) {
            $isCoordinator = \App\Models\School::whereHas('nationalCoordinators', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })->where('id', $student->school_id)->exists();
        }

        if (!$isAdmin && !$isCoordinator) {
            $schoolId = $user->school_id ?? ($user->faculty ? $user->faculty->school_id : null);
            if ($student->school_id !== $schoolId) {
                return response()->json(['status' => false, 'message' => 'Unauthorized access to this student.'], 403);
            }
        }

        return $student;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    protected function findExistingSubmission(int $userId, array $validated): ?StudentProgress
    {
        $query = StudentProgress::query()
            ->where('user_id', $userId)
            ->where('course_id', $validated['course_id'])
            ->where('module_id', $validated['module_id']);

        if (! empty($validated['submodule_id'])) {
            $query->where('submodule_id', $validated['submodule_id']);
        } else {
            $query->whereNull('submodule_id');
        }

        if (! empty($validated['criteria_id'])) {
            $query->where('criteria_id', $validated['criteria_id']);
        } else {
            $query->whereNull('criteria_id');
        }

        return $query->first();
    }
}

