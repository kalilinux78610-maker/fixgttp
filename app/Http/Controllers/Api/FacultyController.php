<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class FacultyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = min((int) $request->get('per_page', 20), 100);

            $user = auth('api')->user();
            $query = Faculty::with(['school', 'user']);

            if ($user) {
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
            }

            $facultiesPaginator = $query->paginate($perPage);

            $transformedItems = collect($facultiesPaginator->items())->map(function ($faculty) {
                if ($faculty->institute === 'college') {
                    $query = Student::where('is_active', true)->where('institute', 'college');
                    if (!empty($faculty->department)) {
                        $query->whereIn('department', $faculty->department);
                    }
                    if (!empty($faculty->program)) {
                        $query->whereIn('program', $faculty->program);
                    }
                    if (!empty($faculty->semester)) {
                        $query->whereIn('semester', $faculty->semester);
                    }
                    if (!empty($faculty->section)) {
                        $query->whereIn('section', $faculty->section);
                    }
                    $faculty->students_count = $query->count();
                } else {
                    $classes = $faculty->class_id ?? [];
                    if (is_array($classes) && !empty($classes)) {
                        $faculty->students_count = Student::where('is_active', true)
                            ->whereIn('class_id', $classes)
                            ->count();
                    } else {
                        $faculty->students_count = 0;
                    }
                }
                return $faculty;
            });

            return response()->json([
                'status'  => true,
                'message' => 'Faculties list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $facultiesPaginator->currentPage(),
                    'last_page'    => $facultiesPaginator->lastPage(),
                    'per_page'     => $facultiesPaginator->perPage(),
                    'total'        => $facultiesPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Faculty index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    public function show($id, Request $request): JsonResponse
    {
        try {
            $faculty = Faculty::with(['school', 'user'])->find($id);

            if (! $faculty) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Faculty not found',
                ], 404);
            }

            $user = auth('api')->user();
            if ($user) {
                $isAdmin = $user->hasRole('Super Admin', 'web') || $user->hasRole('Super Admin', 'api') ||
                           $user->hasRole('Admin', 'web') || $user->hasRole('Admin', 'api');

                $isCoordinator = false;
                if ($user->hasRole('National Coordinator', 'web') || $user->hasRole('National Coordinator', 'api')) {
                    $isCoordinator = \App\Models\School::whereHas('nationalCoordinators', function ($q) use ($user) {
                        $q->where('users.id', $user->id);
                    })->where('id', $faculty->school_id)->exists();
                }

                if (!$isAdmin && !$isCoordinator) {
                    $schoolId = $user->school_id ?? ($user->faculty ? $user->faculty->school_id : null);
                    if ($faculty->school_id !== $schoolId) {
                        return response()->json([
                            'status'  => false,
                            'message' => 'Unauthorized access to this faculty.',
                        ], 403);
                    }
                }
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $query = Student::with([
                    'user:id,name,email,phone,avatar',
                    'schoolClass:id,name,section',
                    'school:id,name'
                ])
                ->where('is_active', true);

            if ($faculty->institute === 'college') {
                if (!empty($faculty->department)) {
                    $query->whereIn('department', $faculty->department);
                }
                if (!empty($faculty->program)) {
                    $query->whereIn('program', $faculty->program);
                }
                if (!empty($faculty->semester)) {
                    $query->whereIn('semester', $faculty->semester);
                }
                if (!empty($faculty->section)) {
                    $query->whereIn('section', $faculty->section);
                }
            } else {
                $query->whereIn('class_id', $faculty->class_id ?? []);
            }

            $studentsPaginator = $query->orderBy('roll_number')->paginate($perPage);

            $studentsTransformed = collect($studentsPaginator->items())->map(fn ($s) => [
                'id'               => $s->id,
                'name'             => $s->user?->name,
                'email'            => $s->user?->email,
                'phone'            => $s->user?->phone,
                'avatar'           => $s->user?->avatar,

                'roll_number'      => $s->roll_number,
                'admission_number' => $s->admission_number,

                'class'            => $s->schoolClass
                    ? "{$s->schoolClass->name} {$s->schoolClass->section}"
                    : null,

                'school_id'        => $s->school_id,
                'institute_name'   => $s->school?->name,
                'institute_type'   => $s->institute,

                'gender'           => $s->gender,
                'blood_group'      => $s->blood_group,
                'date_of_birth'    => $s->date_of_birth?->format('Y-m-d'),
                'parent_name'      => $s->parent_name,
                'parent_mobile'    => $s->parent_mobile,

                'department'       => $s->department,
                'semester'         => $s->semester,
                'program'          => $s->program,
                'section'          => $s->section,
                'progress_percentage' => $s->calculateOverallProgress(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Faculty details fetched successfully.',
                'data' => [
                    'faculty'        => $faculty,
                    'students_count' => $studentsPaginator->total(),
                    'students'       => $studentsTransformed,
                    'meta'           => [
                        'current_page' => $studentsPaginator->currentPage(),
                        'last_page'    => $studentsPaginator->lastPage(),
                        'per_page'     => $studentsPaginator->perPage(),
                        'total'        => $studentsPaginator->total(),
                    ]
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Faculty show failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}