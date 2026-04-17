<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $subjects = Subject::where('school_id', $schoolId)
                ->orderBy('name')
                ->get(['id', 'name', 'code']);

            return response()->json([
                'message' => 'Subjects list',
                'data'    => $subjects,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load subjects.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
