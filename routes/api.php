<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\SyllabusController;
use App\Http\Controllers\Api\TimetableController;
use App\Http\Controllers\Api\NoticeController;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\FacultyController;
use App\Http\Controllers\Api\PrincipalController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\NationalCoordinatorController;

// ─── Public Auth Routes ───────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('login',            [AuthController::class, 'login']);
    Route::post('resend-otp',       [AuthController::class, 'resendOtp']);
    Route::post('verify-otp',       [AuthController::class, 'verifyOtp']);
    Route::post('forgot-password',  [AuthController::class, 'forgotPassword']);
    Route::post('reset-password',   [AuthController::class, 'resetPassword']);
});

// Refresh token route used by mobile app
Route::post('refresh', [AuthController::class, 'refresh']);

// ─── Protected Routes (JWT) ───────────────────────────────────────────────────
Route::middleware('auth:api')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
        Route::get('profile', [AuthController::class, 'profile']);
    });

    // Dashboard & Resources
    Route::get('dashboard',    [DashboardController::class, 'index']);
    Route::get('schedules',    [ScheduleController::class,    'index']);
    Route::get('subjects',     [SubjectController::class,     'index']);
    Route::get('syllabus',     [SyllabusController::class,    'index']);
    Route::get('timetable',    [TimetableController::class,   'index']);
    Route::get('notices',      [NoticeController::class,      'index']);
    Route::get('schools',      [SchoolController::class,      'index']);
    Route::get('students',     [StudentController::class,     'index']);
    Route::get('students/{student}/courses', [StudentController::class, 'courses']);
    Route::get('classes',      [ClassController::class,       'index']);
    Route::get('courses',      [CourseController::class,      'index']);

    // Certificates API
    Route::get('certificates', function() {
        $user = auth('api')->user();
        $certificates = ($user && $user->student) ? \App\Models\Certificate::where('student_id', $user->student->id)->get() : [];
        return response()->json(['status' => true, 'data' => $certificates]);
    });
    Route::get('v1/certificates', function() {
        $user = auth('api')->user();
        $certificates = ($user && $user->student) ? \App\Models\Certificate::where('student_id', $user->student->id)->get() : [];
        return response()->json(['status' => true, 'data' => $certificates]);
    });
    Route::get('courses/{id}', [CourseController::class,      'show']);
    Route::post('courses/{id}/enroll', [CourseController::class, 'enroll']);
    Route::post('courses/{courseId}/modules/{moduleId}/submodules/{submoduleId}/complete', [CourseController::class, 'completeSubmodule']);
    Route::post('courses/{courseId}/modules/{moduleId}/quiz/submit', [CourseController::class, 'submitQuiz']);
    Route::post('courses/{courseId}/modules/{moduleId}/submodules/{submoduleId}/quiz/submit', [CourseController::class, 'submitQuiz']);
    Route::get('faculty/courses/{id}/students', [CourseController::class, 'courseStudents']);
    Route::get('events',       [EventController::class,       'index']);
    Route::get('events/{id}',  [EventController::class,       'show']);

    // Reports / progress (students: own read + submit; staff: review others + approve/reject)
    Route::get('reports/progress',                 [ReportController::class, 'getStudentProgress']);
    Route::get('reports/progress/{studentId}',     [ReportController::class, 'getStudentProgress']);
    Route::get('admin/submissions/pending',        [ReportController::class, 'getPendingSubmissions']);
    Route::post('reports/submit',                  [ReportController::class, 'submitProgress']);
    Route::post('reports/approve/{submissionId}',  [ReportController::class, 'approveSubmission']);
    Route::post('reports/reject/{submissionId}',   [ReportController::class, 'rejectSubmission']);
    Route::get('/faculties', [FacultyController::class, 'index']); 
    Route::get('/faculties/{id}', [FacultyController::class, 'show']);

    Route::get('/principal/dashboard', [PrincipalController::class, 'index']);
    Route::get('/student/dashboard', [StudentApiController::class, 'index']);
    Route::get('/national-coordinator/dashboard', [NationalCoordinatorController::class, 'index']);
});

