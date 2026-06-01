<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PrincipalController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        if (!$user->hasRole('Principal', 'web')) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Only Principals can access this dashboard.',
            ], 403);
        }

        $schoolId = $user->school_id;

        if (!$schoolId) {
            return response()->json([
                'success' => false,
                'message' => 'Principal account is not associated with any school.',
            ], 400);
        }

        $school = School::find($schoolId);

        if (!$school) {
            return response()->json([
                'success' => false,
                'message' => 'School not found.',
            ], 404);
        }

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

        $students = Student::with(['user:id,name,email,phone,avatar', 'schoolClass:id,name,section'])
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('roll_number')
            ->get()
            ->map(fn ($s) => [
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
            ]);

        $faculties = Faculty::with(['user:id,name,email,phone,avatar'])
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->get()
            ->map(fn ($f) => [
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
            'success' => true,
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
                'students'             => $students,
                'faculties'            => $faculties,
            ]
        ]);
    }
}
