<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NationalCoordinatorController extends Controller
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

            if (!$user->hasRole('National Coordinator', 'web')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Forbidden. Only National Coordinators can access this dashboard.',
                ], 403);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $schoolsQuery = School::where('national_coordinator_id', $user->id);
            $schoolIds = $schoolsQuery->pluck('id');
            $institutesCount = $schoolsQuery->count();
            
            $schoolsPaginator = $schoolsQuery->paginate($perPage);

            $totalStudents = Student::whereIn('school_id', $schoolIds)
                ->where('is_active', true)
                ->count();

            $totalActiveCourses = Course::where('status', 'published')
                ->where(function ($q) use ($schoolIds) {
                    $q->where('enrollment_type', 'open')
                        ->orWhere(function ($sq) use ($schoolIds) {
                            $sq->where('enrollment_type', 'invite')
                                ->whereHas('institutes', fn ($iq) => $iq->whereIn('schools.id', $schoolIds));
                        });
                })
                ->count();

            return response()->json([
                'status'  => true,
                'message' => 'Dashboard data fetched successfully.',
                'data' => [
                    'institutes_count'     => $institutesCount,
                    'total_active_courses' => $totalActiveCourses,
                    'total_students'       => $totalStudents,
                    'institutes'           => collect($schoolsPaginator->items())->map(fn($school) => [
                        'id'             => $school->id,
                        'name'           => $school->name,
                        'code'           => $school->code,
                        'institute_type' => $school->institute,
                    ]),
                    'institutes_meta'      => [
                        'current_page' => $schoolsPaginator->currentPage(),
                        'last_page'    => $schoolsPaginator->lastPage(),
                        'per_page'     => $schoolsPaginator->perPage(),
                        'total'        => $schoolsPaginator->total(),
                    ],
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('National Coordinator dashboard failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

