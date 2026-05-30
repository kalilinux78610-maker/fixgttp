<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'error' => 'Unauthenticated user',
                ], 401);
            }

            if ($user->isStudentAccount()) {
                return response()->json([
                    'error' => 'Students cannot access the student directory.',
                ], 403);
            }

            $students = Student::with([
                    'user:id,name,email,phone,avatar',
                    'schoolClass:id,name,section',
                    'school:id,name'
                ])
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

                    // 👇 School info added
                    'school_id'        => $s->school_id,
                  'institute_name' => $s->school?->name,
                'institute_type' => $s->institute,

                    'gender'           => $s->gender,
                    'blood_group'      => $s->blood_group,
                    'date_of_birth'    => $s->date_of_birth?->format('Y-m-d'),
                    'parent_name'      => $s->parent_name,
                    'parent_mobile'    => $s->parent_mobile,
                ]);

            return response()->json([
                'message' => 'Students list',
                'data'    => $students,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load students.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}