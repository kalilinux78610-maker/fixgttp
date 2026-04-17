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
            $schoolId = $user->school_id;

            $notices = Notice::with('createdBy:id,name')
                ->published()
                ->visibleTo($schoolId)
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
