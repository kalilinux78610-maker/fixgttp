<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $schoolId = $user->school_id;

            $perPage = min((int) $request->get('per_page', 20), 100);

            $subjectsPaginator = Subject::where('school_id', $schoolId)
                ->orderBy('name')
                ->paginate($perPage, ['id', 'name', 'code']);

            return response()->json([
                'status'  => true,
                'message' => 'Subjects list fetched successfully.',
                'data'    => $subjectsPaginator->items(),
                'meta'    => [
                    'current_page' => $subjectsPaginator->currentPage(),
                    'last_page'    => $subjectsPaginator->lastPage(),
                    'per_page'     => $subjectsPaginator->perPage(),
                    'total'        => $subjectsPaginator->total(),
                ],
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Subject index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

