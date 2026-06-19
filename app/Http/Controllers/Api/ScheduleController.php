<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            $schoolId = $user?->school_id;

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $perPage = min((int) $request->get('per_page', 20), 100);

            $schedulesPaginator = Schedule::with(['faculty:id,name', 'syllabus:id,title'])
                ->where('school_id', $schoolId)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->paginate($perPage);

            $transformedItems = collect($schedulesPaginator->items())->map(fn ($s) => [
                'id'            => $s->id,
                'class_name'    => $s->class_name,
                'subject'       => $s->subject,
                'day'           => $s->day_name,
                'start_time'    => $s->start_time?->format('H:i'),
                'end_time'      => $s->end_time?->format('H:i'),
                'schedule_date' => $s->schedule_date?->format('Y-m-d'),
                'faculty'       => $s->faculty?->name,
                'syllabus'      => $s->syllabus?->title,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Schedules list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $schedulesPaginator->currentPage(),
                    'last_page'    => $schedulesPaginator->lastPage(),
                    'per_page'     => $schedulesPaginator->perPage(),
                    'total'        => $schedulesPaginator->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Schedule index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}

