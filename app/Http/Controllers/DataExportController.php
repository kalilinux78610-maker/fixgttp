<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\TimetableItem;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\School;
use App\Models\Student;
use Illuminate\Http\Request;

class DataExportController extends Controller
{
    private function streamCsv($fileName, $headers_cols, $records, $rowCallback)
    {
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $callback = function() use($records, $headers_cols, $rowCallback) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers_cols);

            foreach ($records as $record) {
                fputcsv($file, $rowCallback($record));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportSchedules()
    {
        $records = Schedule::with(['school', 'faculty'])->get();
        return $this->streamCsv('schedules_export.csv', ['School', 'Class', 'Subject', 'Faculty', 'Day', 'Start Time', 'End Time', 'Date'], $records, function($r) {
            return [
                $r->school ? $r->school->name : '-',
                $r->class_name ?? '-',
                $r->subject ?? '-',
                $r->faculty ? $r->faculty->name : '-',
                $r->day_of_week ?? '-',
                $r->start_time ?? '-',
                $r->end_time ?? '-',
                $r->schedule_date ?? '-'
            ];
        });
    }

    public function exportSubjects()
    {
        $records = Subject::all();
        return $this->streamCsv('subjects_export.csv', ['Name', 'Code', 'Class'], $records, function($r) {
            return [
                $r->name,
                $r->code,
                $r->schoolClass ? $r->schoolClass->name : '-'
            ];
        });
    }

    public function exportSyllabus()
    {
        $records = Syllabus::all();
        return $this->streamCsv('syllabus_export.csv', ['Title', 'Class', 'Subject'], $records, function($r) {
            return [
                $r->title,
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->subject ? $r->subject->name : '-'
            ];
        });
    }

    public function exportTimeTable()
    {
        $records = TimetableItem::with(['schoolClass', 'subject', 'faculty'])->get();
        return $this->streamCsv('timetable_export.csv', ['Class', 'Subject', 'Faculty', 'Day', 'Start Time', 'End Time'], $records, function($r) {
            return [
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->subject ? $r->subject->name : '-',
                $r->faculty ? $r->faculty->name : '-',
                $r->day_of_week,
                $r->start_time,
                $r->end_time
            ];
        });
    }

    public function exportNotices()
    {
        $records = Notice::with(['author', 'school'])->get();
        return $this->streamCsv('notices_export.csv', ['Title', 'Type', 'Author', 'School', 'Date'], $records, function($r) {
            return [
                $r->title,
                $r->type ?? '-',
                $r->author ? $r->author->name : '-',
                $r->school ? $r->school->name : '-',
                $r->created_at ? $r->created_at->format('Y-m-d') : '-'
            ];
        });
    }

    public function exportClasses()
    {
        $records = SchoolClass::with(['school'])->get();
        return $this->streamCsv('classes_export.csv', ['Name', 'Section', 'School'], $records, function($r) {
            return [
                $r->name,
                $r->section ?? '-',
                $r->school ? $r->school->name : '-'
            ];
        });
    }

    public function exportSchools()
    {
        $records = School::all();
        return $this->streamCsv('schools_export.csv', ['Name', 'Email', 'Phone', 'Address'], $records, function($r) {
            return [
                $r->name,
                $r->email ?? '-',
                $r->phone ?? '-',
                $r->address ?? '-'
            ];
        });
    }

    public function exportStudents()
    {
        $records = Student::with(['user', 'school', 'schoolClass'])->get();
        return $this->streamCsv('students_export.csv', ['Name', 'Admission Number', 'Roll Number', 'School', 'Class', 'Active'], $records, function($r) {
            return [
                $r->user ? $r->user->name : '-',
                $r->admission_number ?? '-',
                $r->roll_number ?? '-',
                $r->school ? $r->school->name : '-',
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->is_active ? 'Yes' : 'No'
            ];
        });
    }
}
