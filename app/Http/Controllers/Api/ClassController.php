<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $classes = SchoolClass::where('school_id', $schoolId)
                ->orderBy('name')
                ->orderBy('section')
                ->get(['id', 'name', 'section', 'academic_year', 'capacity']);

            return response()->json([
                'message' => 'Classes list',
                'data'    => $classes,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load classes.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
