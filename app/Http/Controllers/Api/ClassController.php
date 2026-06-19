<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            $schoolId = $user->school_id;

            $perPage = min((int) $request->get('per_page', 20), 100);

            $classes = SchoolClass::where('school_id', $schoolId)
                ->orderBy('name')
                ->orderBy('section')
                ->select(['id', 'name', 'section', 'academic_year', 'capacity'])
                ->paginate($perPage);

            return response()->json([
                'status'  => true,
                'message' => 'Classes list fetched successfully.',
                'data'    => $classes->items(),
                'meta'    => [
                    'current_page' => $classes->currentPage(),
                    'last_page'    => $classes->lastPage(),
                    'per_page'     => $classes->perPage(),
                    'total'        => $classes->total(),
                ],
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Class index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

