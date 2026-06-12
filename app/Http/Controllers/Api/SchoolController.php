<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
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

            if (! $schoolId && $user->student) {
                $schoolId = $user->student->school_id;
            }

            if (! $schoolId && $user->faculty) {
                $schoolId = $user->faculty->school_id;
            }

            $query = School::where('is_active', true);

            if (
                $user->hasRole('Super Admin', 'web') ||
                $user->hasRole('Super Admin', 'api') ||
                $user->hasRole('Admin', 'web') ||
                $user->hasRole('Admin', 'api')
            ) {
            }

            elseif (
                $user->hasRole('National Coordinator', 'web') ||
                $user->hasRole('National Coordinator', 'api')
            ) {
                $query->whereHas('nationalCoordinators', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                });
            }

            else {
                if (! $schoolId) {
                    return response()->json([
                        'message' => 'No school assigned to this user.',
                        'data'    => [],
                    ]);
                }

                $query->where('id', $schoolId);
            }

            $schools = $query
                ->withCount('students')
                ->with([
                    'users' => fn ($q) => $q
                        ->role(['Principal', 'Faculty'], 'web')
                        ->select('id', 'name', 'school_id'),

                    'users.roles:id,name',
                    'nationalCoordinators:id,name'
                ])
                ->get()
                ->map(function ($school) {
                    $grouped = $school->users
                        ->groupBy(fn ($user) => $user->roles->pluck('name')->first());

                    return [
                        'id'                 => $school->id,
                        'name'               => $school->name,
                        'code'               => $school->code,
                        'address'            => $school->address,
                        'phone'              => $school->phone,
                        'email'              => $school->email,
                        'logo'               => $school->logo,
                        'total_principals'   => $grouped->get('Principal', collect())->count(),
                        'total_faculties'    => $grouped->get('Faculty', collect())->count(),
                        'total_coordinators' => $school->nationalCoordinators->count(),
                        'total_students'     => $school->students_count,
                        'principals'         => $grouped->get('Principal', collect())->pluck('name')->values(),
                        'coordinators'       => $school->nationalCoordinators->pluck('name')->values(),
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