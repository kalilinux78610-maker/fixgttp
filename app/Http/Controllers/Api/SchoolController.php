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

            $schools = School::where('is_active', true)
                ->when($schoolId, fn ($q) => $q->where('id', $schoolId))
                ->withCount(['students'])
                ->with([
                    'users' => fn ($q) => $q->role(['Principal', 'Faculty', 'National Coordinator'], 'web')
                        ->select('id', 'name', 'school_id'),
                    'users.roles:id,name',
                ])
                ->get()
                ->map(function ($school) {
                    // Group pre-loaded users by role (no extra queries)
                    $grouped = $school->users->groupBy(fn ($u) => $u->roles->pluck('name')->first());

                    return [
                        'id'                 => $school->id,
                        'name'               => $school->name,
                        'code'               => $school->code,
                        'address'            => $school->address,
                        'phone'              => $school->phone,
                        'email'              => $school->email,
                        'logo'               => $school->logo,

                        // Counts — derived from pre-loaded data, zero extra queries
                        'total_principals'   => $grouped->get('Principal', collect())->count(),
                        'total_faculties'    => $grouped->get('Faculty', collect())->count(),
                        'total_coordinators' => $grouped->get('National Coordinator', collect())->count(),
                        'total_students'     => $school->students_count,

                        // Names — derived from same pre-loaded users
                        'principals'         => $grouped->get('Principal', collect())->pluck('name'),
                        'coordinators'       => $grouped->get('National Coordinator', collect())->pluck('name'),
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