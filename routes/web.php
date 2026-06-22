<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CertificatesController;
// Route::get("/", function () { return view('welcome'); })->name('home');
Route::redirect('/', '/admin');
Route::redirect('/login', '/admin/login')->name('login');
Route::get('/privacy-policy', function () { return view('privacy'); })->name('privacy');
Route::get('/export/certificates', [CertificatesController::class, 'export'])->name('export.certificates');

use App\Http\Controllers\DataExportController;
Route::get('/export/schedules', [DataExportController::class, 'exportSchedules'])->name('export.schedules');
Route::get('/export/subjects', [DataExportController::class, 'exportSubjects'])->name('export.subjects');
Route::get('/export/syllabus', [DataExportController::class, 'exportSyllabus'])->name('export.syllabus');
Route::get('/export/timetable', [DataExportController::class, 'exportTimeTable'])->name('export.timetable');
Route::get('/export/notices', [DataExportController::class, 'exportNotices'])->name('export.notices');
Route::get('/export/classes', [DataExportController::class, 'exportClasses'])->name('export.classes');
Route::get('/export/schools', [DataExportController::class, 'exportSchools'])->name('export.schools');
Route::get('/export/students', [DataExportController::class, 'exportStudents'])->name('export.students');
Route::get('/export/faculties', [DataExportController::class, 'exportFaculties'])->name('export.faculties');
