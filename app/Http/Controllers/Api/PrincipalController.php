<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PrincipalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            if (!$user instanceof \App\Models\User) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            if (!$user->hasRole('Principal', 'web')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Forbidden. Only Principals can access this dashboard.',
                ], 403);
            }

            $schoolId = $user->school_id;

            if (!$schoolId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Principal account is not associated with any school.',
                ], 400);
            }

            $school = School::find($schoolId);

            if (!$school) {
                return response()->json([
                    'status'  => false,
                    'message' => 'School not found.',
                ], 404);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $studentsCount = Student::where('school_id', $schoolId)
                ->where('is_active', true)
                ->count();
            
            $facultiesCount = Faculty::where('school_id', $schoolId)
                ->where('is_active', true)
                ->count();

            $activeCoursesCount = Course::where('status', 'published')
                ->where(function ($q) use ($schoolId) {
                    $q->where('enrollment_type', 'open')
                        ->orWhere(function ($sq) use ($schoolId) {
                            $sq->where('enrollment_type', 'invite')
                                ->whereHas('institutes', fn ($iq) => $iq->where('schools.id', $schoolId));
                        });
                })
                ->count();

            $studentsPaginator = Student::with(['user:id,name,email,phone,avatar', 'schoolClass:id,name,section'])
                ->where('school_id', $schoolId)
                ->where('is_active', true)
                ->orderBy('roll_number')
                ->paginate($perPage, ['*'], 'students_page');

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

            $facultiesPaginator = Faculty::with(['user:id,name,email,phone,avatar'])
                ->where('school_id', $schoolId)
                ->where('is_active', true)
                ->paginate($perPage, ['*'], 'faculties_page');

            $facultiesTransformed = collect($facultiesPaginator->items())->map(fn ($f) => [
                'id'               => $f->id,
                'name'             => $f->user?->name,
                'email'            => $f->user?->email,
                'phone'            => $f->user?->phone,
                'avatar'           => $f->user?->avatar,
                'roll_number'      => $f->roll_number,
                'date_of_birth'    => $f->date_of_birth?->format('Y-m-d'),
                'gender'           => $f->gender,
                'blood_group'      => $f->blood_group,
                'address'          => $f->address,
                'class_id'         => $f->class_id,
                'section'          => $f->section,
                'department'       => $f->department,
                'program'          => $f->program,
                'semester'         => $f->semester,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Principal dashboard data fetched successfully.',
                'data' => [
                    'school' => [
                        'id'   => $school->id,
                        'name' => $school->name,
                        'code' => $school->code,
                        'institute_type' => $school->institute,
                    ],
                    'students_count'       => $studentsCount,
                    'faculties_count'      => $facultiesCount,
                    'active_courses_count' => $activeCoursesCount,
                    'students'             => $studentsTransformed,
                    'students_meta'        => [
                        'current_page' => $studentsPaginator->currentPage(),
                        'last_page'    => $studentsPaginator->lastPage(),
                        'per_page'     => $studentsPaginator->perPage(),
                        'total'        => $studentsPaginator->total(),
                    ],
                    'faculties'            => $facultiesTransformed,
                    'faculties_meta'       => [
                        'current_page' => $facultiesPaginator->currentPage(),
                        'last_page'    => $facultiesPaginator->lastPage(),
                        'per_page'     => $facultiesPaginator->perPage(),
                        'total'        => $facultiesPaginator->total(),
                    ],
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Principal dashboard failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

