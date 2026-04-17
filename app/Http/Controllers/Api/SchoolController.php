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
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $schools = School::where('is_active', true)
                ->when($schoolId, fn ($q) => $q->where('id', $schoolId))
                ->get(['id', 'name', 'code', 'address', 'phone', 'email', 'logo']);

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
