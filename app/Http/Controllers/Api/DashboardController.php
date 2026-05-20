<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Notice;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\Course;
class DashboardController extends Controller
{
   public function index(): JsonResponse
    {
        try {
        $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'message' => 'Unauthenticated. Please login first.',
        ], 401);
    }

    $isSuperAdmin = $user->hasRole('Super Admin', 'web');

    return response()->json([
        'message' => 'Dashboard data',
        'data'    => [
            'total_schools' => School::count(),

           
            'total_students' => $isSuperAdmin
                ? Student::count()
                : Student::where('school_id', $user->school_id)->count(),
            'average_students' => $isSuperAdmin
                ? (School::count() > 0 
                    ? round(Student::count() / School::count()) 
                    : 0)
                : 0,    

            'total_classes' => $isSuperAdmin
                ? SchoolClass::count()
                : SchoolClass::where('school_id', $user->school_id)->count(),

            'total_notices' => $isSuperAdmin
                ? Notice::count()
                : Notice::where('school_id', $user->school_id)->count(),

            // 'total_schedules' => $isSuperAdmin
            //     ? Schedule::count()
            //     : Schedule::where('school_id', $user->school_id)->count(),

            // 'total_syllabi' => $isSuperAdmin
            //     ? Syllabus::count()
            //     : Syllabus::where('school_id', $user->school_id)->count(),

            'total_certificates' => $isSuperAdmin
                ? Certificate::count()
                : Certificate::where('school_id', $user->school_id)->count(),

            'total_users' => $isSuperAdmin
                ? User::count()
                : User::where('school_id', $user->school_id)->count(),

            'total_principals' => User::role('Principal')->count(),
            'total_faculties' => User::role('Faculty')->count(),
            // 'total_coordinators' => User::role('National Coordinator')->count(),
            'total_courses' => Course::count(),
        ],
    ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong while fetching dashboard data.',
                'error'   => $e->getMessage(), 
            ], 500);
        }
    }
}