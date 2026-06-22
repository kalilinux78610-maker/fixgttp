<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NoticeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated. Please login first.',
                ], 401);
            }

            $perPage = min((int) $request->input('per_page', 20), 100);

            $query = Notice::with('createdBy:id,name')->published();

            $isAdmin = $user->hasRole(['Super Admin', 'Admin', 'National Coordinator'], 'web') || 
                       $user->hasRole(['Super Admin', 'Admin', 'National Coordinator'], 'api');

            if ($isAdmin) {
                // Admins see all published notices
            } elseif ($user->isStudentAccount()) {
                $student = $user->student;
                if ($student) {
                    $query->forStudent($student);
                } else {
                    $query->global();
                }
            } elseif ($user->hasRole(['Principal', 'principal'], 'web') || $user->hasRole(['Principal', 'principal'], 'api')) {
                if ($user->school_id) {
                    $query->visibleTo($user->school_id)->forAudience('principals');
                } else {
                    $query->global()->forAudience('principals');
                }
            } elseif ($user->hasRole(['Faculty', 'faculty'], 'web') || $user->hasRole(['Faculty', 'faculty'], 'api')) {
                if ($user->school_id) {
                    $query->visibleTo($user->school_id)->forAudience('faculty');
                } else {
                    $query->global()->forAudience('faculty');
                }
            } elseif ($user->school_id) {
                $query->visibleTo($user->school_id);
            }

            $noticesPaginator = $query->latest('publish_at')->paginate($perPage);

            // Pre-fetch schools to avoid N+1
            $allSchoolIds = [];
            foreach ($noticesPaginator->items() as $n) {
                if (!empty($n->school_ids)) {
                    $ids = is_array($n->school_ids) ? $n->school_ids : (is_string($n->school_ids) ? json_decode((string) $n->school_ids, true) : []);
                    if (is_array($ids)) {
                        $allSchoolIds = array_merge($allSchoolIds, $ids);
                    }
                }
            }
            $allSchoolIds = array_unique($allSchoolIds);
            
            $schoolsMap = collect();
            if (!empty($allSchoolIds)) {
                $schoolsMap = School::whereIn('id', $allSchoolIds)->pluck('name', 'id');
            }

            $transformedItems = collect($noticesPaginator->items())->map(function ($n) use ($schoolsMap) {
                $schoolIds = [];
                if (!empty($n->school_ids)) {
                    $schoolIds = is_array($n->school_ids)
                        ? $n->school_ids
                        : (is_string($n->school_ids) ? json_decode((string) $n->school_ids, true) : []);
                }

                $schoolNames = [];
                if (is_array($schoolIds)) {
                    foreach ($schoolIds as $id) {
                        if (isset($schoolsMap[$id])) {
                            $schoolNames[] = $schoolsMap[$id];
                        }
                    }
                }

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
                    'is_global'        => method_exists($n, 'isGlobal') ? $n->isGlobal() : false,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Notices list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $noticesPaginator->currentPage(),
                    'last_page'    => $noticesPaginator->lastPage(),
                    'per_page'     => $noticesPaginator->perPage(),
                    'total'        => $noticesPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Notice index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
