<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $student  = \App\Models\Student::where('user_id', $user->id)->first();

            if (!$student) {
                return response()->json(['error' => 'Student record not found'], 404);
            }

            $notices = Notice::with('createdBy:id,name')
                ->published()
                ->forStudent($student)
                ->latest('publish_at')
                ->get()
                ->map(fn ($n) => [
                    'id'              => $n->id,
                    'title'           => $n->title,
                    'body'            => $n->body,
                    'type'            => $n->type,
                    'target_audience' => $n->target_audience,
                    'target_class'    => $n->target_class,
                    'created_by'      => $n->createdBy?->name,
                    'publish_at'      => $n->publish_at?->format('Y-m-d H:i'),
                    'expires_at'      => $n->expires_at?->format('Y-m-d H:i'),
                    'is_global'       => $n->isGlobal(),
                ]);

            return response()->json([
                'message' => 'Notices list',
                'data'    => $notices,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load notices.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
