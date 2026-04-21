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

            $schoolId = $user->school_id;

            return response()->json([
                'message' => 'Dashboard data',
                'data'    => [
                    'total_schools'      => School::count(),
                    'total_students'     => Student::where('school_id', $schoolId)->count(),
                    'total_classes'      => SchoolClass::where('school_id', $schoolId)->count(),
                    'total_notices'      => Notice::where('school_id', $schoolId)->count(),
                    'total_schedules'    => Schedule::where('school_id', $schoolId)->count(),
                    'total_syllabi'      => Syllabus::where('school_id', $schoolId)->count(),
                    'total_certificates' => Certificate::where('school_id', $schoolId)->count(),
                    'total_users'        => User::where('school_id', $schoolId)->count(),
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