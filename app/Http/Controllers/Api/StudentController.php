<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated user',
                ], 401);
            }

            if ($user->isStudentAccount()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Students cannot access the student directory.',
                ], 403);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $query = Student::with([
                    'user:id,name,email,phone,avatar',
                    'schoolClass:id,name,section',
                    'school:id,name,institute',
                ])
                ->where('is_active', true);

            $isAdmin = $user->hasRole('Super Admin', 'web') || $user->hasRole('Super Admin', 'api') ||
                       $user->hasRole('Admin', 'web') || $user->hasRole('Admin', 'api');

            if ($user->hasRole('National Coordinator', 'web') || $user->hasRole('National Coordinator', 'api')) {
                $query->whereHas('school.nationalCoordinators', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                });
            } elseif (!$isAdmin) {
                $schoolId = $user->school_id ?? ($user->faculty ? $user->faculty->school_id : null);
                if ($schoolId) {
                    $query->where('school_id', $schoolId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            }

            $studentsPaginator = $query->orderBy('roll_number')->paginate($perPage);

            $transformedItems = collect($studentsPaginator->items())->map(function ($s) {
                return [
                    'id' => $s->id,

                    // User Details
                    'name' => $s->user?->name,
                    'email' => $s->user?->email,
                    'phone' => $s->user?->phone,
                    'avatar' => $s->user?->avatar,

                    // Student Details
                    'roll_number' => $s->roll_number,
                    'admission_number' => $s->admission_number,
                    'date_of_birth' => $s->date_of_birth?->format('Y-m-d'),
                    'gender' => $s->gender,
                    'blood_group' => $s->blood_group,

                    // Academic Details
                    'class_id' => $s->class_id,
                    'class' => $s->schoolClass
                        ? trim($s->schoolClass->name . ' ' . $s->schoolClass->section)
                        : null,
                    'section' => $s->section,
                    'department' => $s->department,
                    'semester' => $s->semester,
                    'program' => $s->program,

                    // Institute Details
                    'school_id' => $s->school_id,
                    'institute_name' => $s->school?->name,
                    'institute_type' => $s->school?->institute,

                    // Progress Details
                    'progress_percentage' => $s->calculateOverallProgress(),

                    // Parent Details
                    'parent_name' => $s->parent_name,
                    'parent_mobile' => $s->parent_mobile,
                    'father_name' => $s->father_name,
                    'father_contact_number' => $s->father_contact_number,

                    // Contact Details
                    'mobile_number' => $s->mobile_number,
                    'alternative_mobile_number' => $s->alternative_mobile_number,
                    'address' => $s->address,
                    'city' => $s->city,
                    'state' => $s->state,
                    'state_code' => $s->state_code,

                    // Other
                    'image' => $s->image,
                    'is_active' => $s->is_active,
                    'created_at' => $s->created_at?->toDateTimeString(),
                    'updated_at' => $s->updated_at?->toDateTimeString(),
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Students list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $studentsPaginator->currentPage(),
                    'last_page'    => $studentsPaginator->lastPage(),
                    'per_page'     => $studentsPaginator->perPage(),
                    'total'        => $studentsPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Student index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    public function courses(Request $request, $id): JsonResponse
    {
        try {
            $student = Student::find($id);
            if (!$student) {
                return response()->json(['status' => false, 'message' => 'Student not found.'], 404);
            }

            $user = $student->user;
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'User associated with student not found.'], 404);
            }

            $courses = \App\Models\Course::publishedForUser($user)
                ->whereHas('enrolledUsers', fn($q) => $q->where('users.id', $user->id))
                ->get();

            $data = $courses->map(function ($course) use ($user) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'progress_percentage' => $course->calculateProgress($user->id),
                ];
            });

            return response()->json([
                'status' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            \Log::error('Student courses failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }
}
