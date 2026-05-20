<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Get student progress report.
     * If user is student, returns their own report.
     * If admin, requires student_id.
     */
    public function getStudentProgress(Request $request, $studentId = null)
    {
        $user = auth('api')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        // If no studentId provided, use the logged-in user if they are a student
        if (!$studentId) {
            $student = Student::where('user_id', $user->id)->first();
        } else {
            // Check if user has permission to view other students
            // For now, allow Super Admin or based on role
            $student = Student::with('user')->find($studentId);     
        }

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        // Get relevant courses for this student
        $courses = Course::where(function($q) use ($student) {
            $q->where('school_id', $student->school_id)
              ->orWhereHas('studentProgress', function($sq) use ($student) {
                  $sq->where('user_id', $student->user_id);
              });
        })->where('status', 'published')->get();

        $reportData = [
            'student' => [
                'id' => $student->id,
                'name' => $student->user?->name,
                'image' => $student->image ? asset('storage/' . $student->image) : null,
                'institute_type' => $student->institute, // 'School' or 'College'
                'school_name' => $student->school?->name,
                'roll_number' => $student->roll_number,
                'admission_number' => $student->admission_number,
                'class' => $student->schoolClass?->name,
                'section' => $student->section,
                'program' => $student->program,
                'department' => $student->department,
                'semester' => $student->semester,
                'academic_year' => '2024-25', // Placeholder or from record
            ],
            'courses' => $courses->map(function($course) use ($student) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'progress_percentage' => $course->calculateProgress($student->user_id),
                    'modules' => $course->modules->map(function($module) use ($student) {
                        $submission = $student->user->studentProgress()
                            ->where('module_id', $module->id)
                            ->first();

                        return [
                            'id' => $module->id,
                            'title' => $module->title,
                            'type' => $module->type,
                            'status' => $submission ? $submission->status : 'pending',
                            'proof_url' => ($submission && $submission->file_path) ? asset('storage/' . $submission->file_path) : null,
                            'submitted_at' => $submission ? $submission->submitted_at : null,
                        ];
                    })
                ];
            })
        ];

        return response()->json([
            'success' => true,
            'message' => 'Progress report retrieved successfully',
            'data' => $reportData
        ]);
    }

    /**
     * Approve a student submission.
     */
    public function approveSubmission(Request $request, $submissionId)
    {
        $submission = \App\Models\StudentProgress::find($submissionId);
        
        if (!$submission) {
            return response()->json(['success' => false, 'message' => 'Submission not found'], 404);
        }

        $submission->update([
            'status' => 'approved',
            'reviewed_by' => auth('api')->id(),
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Submission approved successfully',
            'data' => $submission
        ]);
    }

    /**
     * Reject a student submission.
     */
    public function rejectSubmission(Request $request, $submissionId)
    {
        $submission = \App\Models\StudentProgress::find($submissionId);
        
        if (!$submission) {
            return response()->json(['success' => false, 'message' => 'Submission not found'], 404);
        }

        $submission->update([
            'status' => 'rejected',
            'reviewed_by' => auth('api')->id(),
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Submission rejected successfully',
            'data' => $submission
        ]);
    }
}
