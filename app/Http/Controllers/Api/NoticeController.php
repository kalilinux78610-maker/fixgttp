<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class NoticeController extends Controller
{
    public function index(): JsonResponse
    {
        try {
                        $user     = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'error' => 'Unauthenticated. Please login first.',
                ], 401);
            }
            $notices = Notice::with('createdBy:id,name')
                ->latest('publish_at')
                ->get()
                ->map(function ($n) {

                    $schoolIds = [];

                    if (!empty($n->school_ids)) {
                        $schoolIds = is_array($n->school_ids)
                            ? $n->school_ids
                            : json_decode($n->school_ids, true);
                    }

                    $schoolNames = School::whereIn('id', $schoolIds ?? [])
                        ->pluck('name')
                        ->values();

                    return [
                        'id'               => $n->id,
                        'institute_type'   => $n->institute,
                        'school_ids'       => $schoolIds,
                        'institute_names'  => $schoolNames,
                        'title'            => $n->title,
                        'body'             => $n->body,
                        'type'             => $n->type,
                        'target_audience'  => $n->target_audience,
                        'target_class'     => $n->target_class,
                        'target_section'   => $n->target_section,
                        'target_program'   => $n->target_program,
                        'target_department'=> $n->target_department,
                        'target_semester'  => $n->target_semester,
                        'created_by'       => $n->createdBy?->name,
                        'publish_at'       => $n->publish_at?->format('Y-m-d H:i'),
                        'expires_at'       => $n->expires_at?->format('Y-m-d H:i'),
                        'is_global'        => method_exists($n, 'isGlobal')
                            ? $n->isGlobal()
                            : false,
                    ];
                });

            return response()->json([
                'message' => 'Notices list',
                'count'   => $notices->count(),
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