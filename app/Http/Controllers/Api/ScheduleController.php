<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $user     = Auth::guard('api')->user();
            $schoolId = $user->school_id;

            $schedules = Schedule::with(['faculty:id,name', 'syllabus:id,title'])
                ->where('school_id', $schoolId)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
                ->map(fn ($s) => [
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
                'message' => 'Schedules list',
                'data'    => $schedules,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load schedules.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
