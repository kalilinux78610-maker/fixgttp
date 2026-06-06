<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\Student;
use App\Models\StudentProgress;
use App\Models\Submodule;
use App\Models\User;
use App\Support\CurriculumApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Student: own progress only (no studentId).
     * Staff: requires studentId for another student.
     */
    public function getStudentProgress(Request $request, $studentId = null): JsonResponse
    {
        $user = auth('api')->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $student = $this->resolveStudentForReport($user, $studentId);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $courses = Course::query()
            ->visibleInStudentReport($student)
            ->withCurriculum()
            ->get();

        $userId = $student->user_id;

        return response()->json([
            'success' => true,
            'message' => 'Progress report retrieved successfully',
            'data' => [
                'student' => [
                    'id' => $student->id,
                    'name' => $student->user?->name,
                    'image' => CurriculumApi::storageUrl($student->image),
                    'institute_type' => $student->institute,
                    'school_name' => $student->school?->name,
                    'roll_number' => $student->roll_number,
                    'admission_number' => $student->admission_number,
                    'class' => $student->schoolClass?->name,
                    'section' => $student->section,
                    'program' => $student->program,
                    'department' => $student->department,
                    'semester' => $student->semester,
                    'academic_year' => '2024-25',
                ],
                'courses' => $courses->map(function (Course $course) use ($userId) {
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'progress_percentage' => $course->calculateProgress($userId),
                        'modules' => $course->modules
                            ->map(fn ($module) => CurriculumApi::module($module, $userId))
                            ->values(),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Mobile app: student submits work for a unit or session (own account only).
     */
    public function submitProgress(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        if (! $user->isStudentAccount() || ! $user->student) {
            return response()->json([
                'success' => false,
                'message' => 'Only student accounts can submit progress.',
            ], 403);
        }

        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'submodule_id' => ['nullable', 'integer', 'exists:submodules,id'],
            'criteria_id' => ['nullable', 'integer', 'exists:module_criterias,id'],
            'submitted_value' => ['nullable', 'string', 'max:65535'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $module = Module::query()->find($validated['module_id']);
        if (! $module || (int) $module->course_id !== (int) $validated['course_id']) {
            return response()->json([
                'success' => false,
                'message' => 'The module does not belong to this course.',
            ], 422);
        }

        if ($module->usesSubmodules()) {
            if (empty($validated['submodule_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'A session is required for units that use sessions.',
                ], 422);
            }
        } elseif (! empty($validated['submodule_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Standalone units cannot include a session id.',
            ], 422);
        }

        if (! empty($validated['submodule_id'])) {
            $submodule = Submodule::query()->find($validated['submodule_id']);
            if (! $submodule || (int) $submodule->module_id !== (int) $module->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'The session does not belong to this unit.',
                ], 422);
            }
        }

        if ($module->criterias()->exists() && empty($validated['criteria_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'A grading criterion is required for this unit.',
            ], 422);
        }

        $submission = $this->findExistingSubmission($user->id, $validated);

        if ($submission && $submission->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'This submission is already approved and cannot be changed.',
            ], 422);
        }

        $filePath = $submission?->file_path;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('student-progress', 'public');
        }

        $attributes = [
            'user_id' => $user->id,
            'course_id' => $validated['course_id'],
            'module_id' => $validated['module_id'],
            'submodule_id' => $validated['submodule_id'] ?? null,
            'criteria_id' => $validated['criteria_id'] ?? null,
            'submitted_value' => $validated['submitted_value'] ?? null,
            'file_path' => $filePath,
            'status' => 'submitted',
            'submitted_at' => now(),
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
            'success' => true,
            'message' => 'Progress submitted successfully',
            'data' => CurriculumApi::submission($submission->fresh()),
        ], 201);
    }

    /**
     * Staff only: approve a submission.
     */
    public function approveSubmission(Request $request, $submissionId): JsonResponse
    {
        $user = auth('api')->user();
        if (! $user?->canReviewStudentSubmissions()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to approve submissions.',
            ], 403);
        }

        $submission = StudentProgress::query()->find($submissionId);

        if (! $submission) {
            return response()->json(['success' => false, 'message' => 'Submission not found'], 404);
        }

        $submission->update([
            'status' => 'approved',
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Submission approved successfully',
            'data' => CurriculumApi::submission($submission->fresh()),
        ]);
    }

    /**
     * Staff only: reject a submission.
     */
    public function rejectSubmission(Request $request, $submissionId): JsonResponse
    {
        $user = auth('api')->user();
        if (! $user?->canReviewStudentSubmissions()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to reject submissions.',
            ], 403);
        }

        $submission = StudentProgress::query()->find($submissionId);

        if (! $submission) {
            return response()->json(['success' => false, 'message' => 'Submission not found'], 404);
        }

        $submission->update([
            'status' => 'rejected',
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Submission rejected successfully',
            'data' => CurriculumApi::submission($submission->fresh()),
        ]);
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
                    'success' => false,
                    'message' => 'Student profile not found for this account.',
                ], 404);
            }

            if ($studentId !== null && (int) $studentId !== (int) $own->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only view your own progress.',
                ], 403);
            }

            return $own;
        }

        if (! $user->canReviewStudentSubmissions()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to view student progress reports.',
            ], 403);
        }

        if ($studentId === null) {
            return response()->json([
                'success' => false,
                'message' => 'Student id is required.',
            ], 422);
        }

        $student = Student::with(['user', 'school', 'schoolClass'])->find($studentId);

        if (! $student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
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
