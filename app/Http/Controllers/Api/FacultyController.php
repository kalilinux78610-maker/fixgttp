<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::with('school', 'user')->get();

        $students = Student::where('is_active', true)
            ->select('id', 'class_id', 'department', 'program', 'semester', 'section', 'institute')
            ->get();

        foreach ($faculties as $faculty) {
            if ($faculty->institute === 'college') {
                $faculty->students_count = $students->filter(function ($student) use ($faculty) {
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
                })->count();
            } else {
                $classes = $faculty->class_id ?? [];
                if (is_array($classes) && !empty($classes)) {
                    $faculty->students_count = $students->whereIn('class_id', $classes)->count();
                } else {
                    $faculty->students_count = 0;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $faculties,
        ]);
    }

    public function show($id)
    {
        $faculty = Faculty::with('school', 'user')->find($id);

        if (! $faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found',
            ], 404);
        }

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

        $students = $query->orderBy('roll_number')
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
            ]);

        return response()->json([
            'success' => true,
            'data' => $faculty,
            'students_count' => $students->count(),
            'students' => $students,
        ]);
    }
}