<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SchoolController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user = Auth::guard('api')->user();

            if (! $user) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            $schoolId = $user->school_id;

            $schools = School::where('is_active', true)
                ->when($schoolId, fn ($q) => $q->where('id', $schoolId))
                ->get()
                ->map(function ($school) {

                    $principalCount = User::where('school_id', $school->id)
                        ->role('Principal', 'web')
                        ->count();

                    $facultyCount = User::where('school_id', $school->id)
                        ->role('Faculty', 'web')
                        ->count();

                    $coordinatorCount = User::where('school_id', $school->id)
                        ->role('National Coordinator', 'web')
                        ->count();

                    $studentCount = Student::where('school_id', $school->id)
                        ->count();
                    $principals = User::where('school_id', $school->id)
                        ->role('Principal', 'web')
                        ->pluck('name');

                    $coordinators = User::where('school_id', $school->id)
                        ->role('National Coordinator', 'web')
                        ->pluck('name');
                    return [
                        'id'                 => $school->id,
                        'name'               => $school->name,
                        'code'               => $school->code,
                        'address'            => $school->address,
                        'phone'              => $school->phone,
                        'email'              => $school->email,
                        'logo'               => $school->logo,

                        // Counts
                        'total_principals'   => $principalCount,
                        'total_faculties'    => $facultyCount,
                        'total_coordinators' => $coordinatorCount,
                        'total_students'     => $studentCount,
                        'principals'         => $principals,
                        'coordinators'       => $coordinators,
                            'created_at'         => $school->created_at,
                    ];
                });

            return response()->json([
                'message' => 'Schools list',
                'data'    => $schools,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load schools.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}