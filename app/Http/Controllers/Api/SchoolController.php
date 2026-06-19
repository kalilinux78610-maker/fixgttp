<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            if (! $user) {
                return response()->json([
                    'status'  => false,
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
                // No restrictions for admins
            } elseif (
                $user->hasRole('National Coordinator', 'web') ||
                $user->hasRole('National Coordinator', 'api')
            ) {
                $query->whereHas('nationalCoordinators', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                });
            } else {
                if (! $schoolId) {
                    return response()->json([
                        'status'  => true,
                        'message' => 'No school assigned to this user.',
                        'data'    => [],
                        'meta'    => [
                            'current_page' => 1,
                            'last_page'    => 1,
                            'per_page'     => 20,
                            'total'        => 0,
                        ],
                    ], 200);
                }

                $query->where('id', $schoolId);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $schoolsPaginator = $query
                ->withCount('students')
                ->with([
                    'users' => fn ($q) => $q
                        ->role(['Principal', 'Faculty'], 'web')
                        ->select('id', 'name', 'school_id'),

                    'users.roles:id,name',
                    'nationalCoordinators:id,name'
                ])
                ->paginate($perPage);

            $transformedItems = collect($schoolsPaginator->items())->map(function ($school) {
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
                'status'  => true,
                'message' => 'Schools list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $schoolsPaginator->currentPage(),
                    'last_page'    => $schoolsPaginator->lastPage(),
                    'per_page'     => $schoolsPaginator->perPage(),
                    'total'        => $schoolsPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('School index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
