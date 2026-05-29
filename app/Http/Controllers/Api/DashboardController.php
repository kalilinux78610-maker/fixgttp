<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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
            $schoolId     = $user->school_id;
            $ttl          = now()->addMinutes(5);

            // Cache key scoped by role type to avoid cross-user leakage
            $scope = $isSuperAdmin ? 'global' : "school_{$schoolId}";

            $data = Cache::remember("dashboard_{$scope}", $ttl, function () use ($isSuperAdmin, $schoolId) {

                $totalSchools  = School::count();
                $totalStudents = $isSuperAdmin
                    ? Student::count()
                    : Student::where('school_id', $schoolId)->count();

                return [
                    'total_schools'      => $totalSchools,
                    'total_students'     => $totalStudents,
                    'average_students'   => $isSuperAdmin
                        ? ($totalSchools > 0 ? round($totalStudents / $totalSchools) : 0)
                        : 0,

                    'total_classes'      => $isSuperAdmin
                        ? SchoolClass::count()
                        : SchoolClass::where('school_id', $schoolId)->count(),

                    'total_notices'      => $isSuperAdmin
                        ? Notice::count()
                        : Notice::where('school_id', $schoolId)->count(),

                    'total_certificates' => $isSuperAdmin
                        ? Certificate::count()
                        : Certificate::whereHas('student', function ($q) use ($schoolId) {
                            $q->where('school_id', $schoolId);
                        })->count(),

                    'total_users'        => $isSuperAdmin
                        ? User::count()
                        : User::where('school_id', $schoolId)->count(),

                    'total_principals' => User::role('Principal', 'web')->count(),
                     'total_faculties'  => User::role('Faculty', 'web')->count(),
                    'total_courses'      => Course::count(),
                ];
            });

            return response()->json([
                'message' => 'Dashboard data',
                'data'    => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong while fetching dashboard data.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}