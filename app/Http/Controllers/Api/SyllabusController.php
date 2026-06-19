<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Syllabus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SyllabusController extends Controller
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

            $syllabiPaginator = Syllabus::with('createdBy:id,name')
                ->where(fn ($q) => $q->where('school_id', $schoolId)->orWhereNull('school_id'))
                ->where('is_active', true)
                ->latest()
                ->paginate($perPage);

            $transformedItems = collect($syllabiPaginator->items())->map(fn ($s) => [
                'id'            => $s->id,
                'title'         => $s->title,
                'academic_year' => $s->academic_year,
                'description'   => $s->description,
                'content'       => $s->content,
                'created_by'    => $s->createdBy?->name,
                'is_global'     => $s->isGlobal(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Syllabus list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $syllabiPaginator->currentPage(),
                    'last_page'    => $syllabiPaginator->lastPage(),
                    'per_page'     => $syllabiPaginator->perPage(),
                    'total'        => $syllabiPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Syllabus index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

