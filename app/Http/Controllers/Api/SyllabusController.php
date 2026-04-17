<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Syllabus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SyllabusController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $syllabi = Syllabus::with('createdBy:id,name')
                ->where(fn ($q) => $q->where('school_id', $schoolId)->orWhereNull('school_id'))
                ->where('is_active', true)
                ->latest()
                ->get()
                ->map(fn ($s) => [
                    'id'            => $s->id,
                    'title'         => $s->title,
                    'academic_year' => $s->academic_year,
                    'description'   => $s->description,
                    'content'       => $s->content,
                    'created_by'    => $s->createdBy?->name,
                    'is_global'     => $s->isGlobal(),
                ]);

            return response()->json([
                'message' => 'Syllabus list',
                'data'    => $syllabi,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load syllabus.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
