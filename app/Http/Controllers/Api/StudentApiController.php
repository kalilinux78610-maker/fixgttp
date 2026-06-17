<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth('api')->user();

            if (!$user instanceof \App\Models\User || !$user->isStudentAccount()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            if (!$user->isStudentAccount()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Forbidden. Only Students can access this dashboard.',
                ], 403);
            }

            $student = Student::with(['user:id,name,email,phone,avatar', 'schoolClass', 'school'])
                ->where('user_id', $user->id)
                ->first();

            if (!$student) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Student profile not found.',
                ], 404);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);
            $facultiesPage = (int) $request->get('faculties_page', 1);
            
            $school = $student->school;
            $schoolClass = $student->schoolClass;
            $schoolId = $student->school_id;

            $allFaculties = Faculty::with('user:id,name,email,phone,avatar')
                ->where('school_id', $schoolId)
                ->where('is_active', true)
                ->get();

            $myFacultiesCollection = $allFaculties->filter(function ($faculty) use ($student) {
                if ($faculty->institute === 'college') {
                    if ($student->institute !== 'college') {
                        return false;
                    }
                    if (!empty($faculty->department) && !in_array($student->department, $faculty->department)) {
                        return false;
                    }
                    if (!empty($faculty->program) && !in_array($student->program, $faculty->program)) {
                        return false;
                    }
                    if (!empty($faculty->semester) && !in_array((string)$student->semester, array_map('strval', $faculty->semester))) {
                        return false;
                    }
                    if (!empty($faculty->section) && !in_array($student->section, $faculty->section)) {
                        return false;
                    }
                    return true;
                } else {
                    $classes = $faculty->class_id ?? [];
                    return is_array($classes) && in_array($student->class_id, $classes);
                }
            })->values()->map(fn ($f) => [
                'id'            => $f->id,
                'name'          => $f->user?->name,
                'email'         => $f->user?->email,
                'phone'         => $f->user?->phone,
                'avatar'        => $f->user?->avatar,
                'roll_number'   => $f->roll_number,
                'gender'        => $f->gender,
                'blood_group'   => $f->blood_group,
                'department'    => $f->department,
                'semester'      => $f->semester,
                'program'       => $f->program,
                'section'       => $f->section,
            ]);

            $facultiesPaginator = new LengthAwarePaginator(
                $myFacultiesCollection->forPage($facultiesPage, $perPage)->values(),
                $myFacultiesCollection->count(),
                $perPage,
                $facultiesPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            $coursesPaginator = Course::where('status', 'published')
                ->where(function ($q) use ($schoolId) {
                    $q->where('enrollment_type', 'open')
                        ->orWhere(function ($sq) use ($schoolId) {
                            $sq->where('enrollment_type', 'invite')
                                ->whereHas('institutes', fn ($iq) => $iq->where('schools.id', $schoolId));
                        });
                })
                ->paginate($perPage, ['*'], 'courses_page');

            $coursesTransformed = collect($coursesPaginator->items())->map(fn ($c) => [
                'id'                  => $c->id,
                'title'               => $c->title,
                'description'         => $c->description,
                'cover_image'         => $c->cover_image,
                'start_date'          => $c->start_date?->format('Y-m-d'),
                'end_date'            => $c->end_date?->format('Y-m-d'),
                'progress_percentage' => $c->calculateProgress($user->id),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Dashboard data fetched successfully.',
                'data' => [
                   'profile' => [
                        'id' => $student->id,
                        'name' => $student->user?->name,
                        'email' => $student->user?->email,
                        'phone' => $student->user?->phone,
                        'avatar' => $student->user?->avatar,
                        'roll_number' => $student->roll_number,
                        'admission_number' => $student->admission_number,
                        'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
                        'gender' => $student->gender,
                        'blood_group' => $student->blood_group,
                        'parent_name' => $student->parent_name,
                        'parent_mobile' => $student->parent_mobile,
                        'father_name' => $student->father_name,
                        'father_contact_number' => $student->father_contact_number,
                        'mobile_number' => $student->mobile_number,
                        'alternative_mobile_number' => $student->alternative_mobile_number,
                        'address' => $student->address,
                        'city' => $student->city,
                        'state' => $student->state,
                        'state_code' => $student->state_code,
                        'department' => $student->department,
                        'semester' => $student->semester,
                        'program' => $student->program,
                        'section' => $student->section,
                        'class_id' => $student->class_id,
                        'school_id' => $student->school_id,
                        'institute_type' => $student->institute,
                        'image' => $student->image,
                        'is_active' => $student->is_active,
                        'created_at' => $student->created_at?->toDateTimeString(),
                        'updated_at' => $student->updated_at?->toDateTimeString(),
                    ],
                    'school' => $school ? [
                        'id'   => $school->id,
                        'name' => $school->name,
                        'code' => $school->code,
                    ] : null,
                    'class' => $schoolClass ? [
                        'id'      => $schoolClass->id,
                        'name'    => $schoolClass->name,
                        'section' => $schoolClass->section,
                    ] : null,
                    'faculties'      => $facultiesPaginator->items(),
                    'faculties_meta' => [
                        'current_page' => $facultiesPaginator->currentPage(),
                        'last_page'    => $facultiesPaginator->lastPage(),
                        'per_page'     => $facultiesPaginator->perPage(),
                        'total'        => $facultiesPaginator->total(),
                    ],
                    'courses'        => $coursesTransformed,
                    'courses_meta'   => [
                        'current_page' => $coursesPaginator->currentPage(),
                        'last_page'    => $coursesPaginator->lastPage(),
                        'per_page'     => $coursesPaginator->perPage(),
                        'total'        => $coursesPaginator->total(),
                    ],
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Student dashboard failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
