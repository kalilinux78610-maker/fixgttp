<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimetableItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TimetableController extends Controller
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

            $days = [
                0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday',
                3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday',
            ];

            $perPage = min((int) $request->get('per_page', 20), 100);

            $itemsPaginator = TimetableItem::with([
                    'teacher:id,name',
                    'class:id,name,section',
                    'subject:id,name,code',
                ])
                ->where('school_id', $schoolId)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->paginate($perPage);

            $transformedItems = collect($itemsPaginator->items())->map(fn ($item) => [
                'id'                     => $item->id,
                'day'                    => $days[$item->day_of_week] ?? 'Unknown',
                'start_time'             => $item->start_time,
                'end_time'               => $item->end_time,
                'teacher'                => $item->teacher?->name,
                'class'                  => $item->class ? trim("{$item->class->name} {$item->class->section}") : null,
                'subject'                => $item->subject?->name,
                'subject_code'           => $item->subject?->code,
                'is_volunteer_available' => $item->is_volunteer_available,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Timetable list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $itemsPaginator->currentPage(),
                    'last_page'    => $itemsPaginator->lastPage(),
                    'per_page'     => $itemsPaginator->perPage(),
                    'total'        => $itemsPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Timetable index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

