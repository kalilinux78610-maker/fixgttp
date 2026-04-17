<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimetableItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TimetableController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $days = [
                0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday',
                3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday',
            ];

            $items = TimetableItem::with([
                    'teacher:id,name',
                    'class:id,name,section',
                    'subject:id,name,code',
                ])
                ->where('school_id', $schoolId)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
                ->map(fn ($item) => [
                    'id'                     => $item->id,
                    'day'                    => $days[$item->day_of_week] ?? 'Unknown',
                    'start_time'             => $item->start_time,
                    'end_time'               => $item->end_time,
                    'teacher'                => $item->teacher?->name,
                    'class'                  => $item->class ? "{$item->class->name} {$item->class->section}" : null,
                    'subject'                => $item->subject?->name,
                    'subject_code'           => $item->subject?->code,
                    'is_volunteer_available' => $item->is_volunteer_available,
                ]);

            return response()->json([
                'message' => 'Timetable list',
                'data'    => $items,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load timetable.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
