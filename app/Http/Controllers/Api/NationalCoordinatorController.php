<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NationalCoordinatorController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        if (!$user->hasRole('National Coordinator', 'web')) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Only National Coordinators can access this dashboard.',
            ], 403);
        }

        $schools = School::where('national_coordinator_id', $user->id)->get();
        $schoolIds = $schools->pluck('id');
        $institutesCount = $schools->count();
        $totalStudents = Student::whereIn('school_id', $schoolIds)
            ->where('is_active', true)
            ->count();

        $totalActiveCourses = Course::where('status', 'published')
            ->where(function ($q) use ($schoolIds) {
                $q->where('enrollment_type', 'open')
                    ->orWhere(function ($sq) use ($schoolIds) {
                        $sq->where('enrollment_type', 'invite')
                            ->whereHas('institutes', fn ($iq) => $iq->whereIn('schools.id', $schoolIds));
                    });
            })
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'institutes_count' => $institutesCount,
                'total_active_courses' => $totalActiveCourses,
                'total_students' => $totalStudents,
                'institutes' => $schools->map(fn($school) => [
                    'id' => $school->id,
                    'name' => $school->name,
                    'code' => $school->code,
                    'institute_type' => $school->institute,
                ])
            ]
        ]);
    }
}
