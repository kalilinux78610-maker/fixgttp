<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\School;
use App\Models\Course;
use App\Models\Event;
use Spatie\Permission\Models\Role;
// use Spatie\Activitylog\Models\Activity;
use Modules\CertificateBuilder\app\Models\CertificateBuilder;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            if (!$user instanceof \App\Models\User) {
                return response()->json([
                    'status'  => false,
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
                $studentQuery = Student::where('is_active', true)
                    ->whereHas('user', function ($query) {
                        $query->whereNotIn(DB::raw('LOWER(name)'), ['dummy', 'mock', 'test', 'test student'])
                              ->whereNotIn(DB::raw('LOWER(email)'), ['dummy@dummy.com', 'test@test.com']);
                    });

                $totalStudents = $isSuperAdmin
                    ? (clone $studentQuery)->count()
                    : (clone $studentQuery)->where('school_id', $schoolId)->count();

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
                        ? DB::table('certificates')->count()
                        : DB::table('certificates')
                            ->join('students', 'certificates.student_id', '=', 'students.id')
                            ->where('students.school_id', $schoolId)
                            ->count(),

                    'total_users'        => $isSuperAdmin
                        ? User::count()
                        : User::where('school_id', $schoolId)->count(),

                    'total_principals' => User::role('Principal', 'web')->count(),
                    'total_faculties'  => User::role('Faculty', 'web')->count(),
                    'total_courses'    => Course::count(),
                    
                    // Added to match sidebar items
                    'total_progress_reports'      => Student::whereHas('user.studentProgress')->count(),
                    'total_events'                => Event::count(),
                    'total_gallery'               => \App\Models\Event::all()->reduce(function ($carry, $event) {
                        return $carry + count(array_filter((array)$event->image));
                    }, 0),
                    'total_certificate_templates' => CertificateBuilder::count(),
                    'total_roles'                 => Role::count(),
                    'total_audit_logs'            => 0, // Activity::count() caused 500 error because spatie/laravel-activitylog is missing
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Dashboard data fetched successfully.',
                'data'    => $data,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dashboard fetch failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while fetching dashboard data.',
            ], 500);
        }
    }
}