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

use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Common\Entity\Row;

class DataExportController extends Controller
{
    private function exportData($fileNameBase, $headers_cols, $records, $rowCallback, $format = 'csv')
    {
        if ($format === 'pdf') {
            $data = [
                'title' => ucwords(str_replace('_', ' ', $fileNameBase)),
                'headers' => $headers_cols,
                'records' => $records,
                'rowCallback' => $rowCallback,
            ];
            $pdf = Pdf::loadView('exports.pdf', $data);
            return $pdf->download($fileNameBase . '.pdf');
        }

        if ($format === 'xlsx') {
            $writer = new XlsxWriter();
            $fileName = $fileNameBase . '.xlsx';
        } else {
            $writer = new CsvWriter();
            $fileName = $fileNameBase . '.csv';
        }

        $writer->openToBrowser($fileName);
        
        // Add headers
        $writer->addRow(Row::fromValues($headers_cols));

        // Add records
        foreach ($records as $record) {
            $writer->addRow(Row::fromValues($rowCallback($record)));
        }

        $writer->close();
        exit;
    }

    public function exportSchedules(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = Schedule::with(['school', 'faculty'])->get();
        return $this->exportData('schedules_export', ['School', 'Class', 'Subject', 'Faculty', 'Day', 'Start Time', 'End Time', 'Date'], $records, function($r) {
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
        }, $format);
    }

    public function exportSubjects(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = Subject::all();
        return $this->exportData('subjects_export', ['Name', 'Code', 'Class'], $records, function($r) {
            return [
                $r->name,
                $r->code,
                $r->schoolClass ? $r->schoolClass->name : '-'
            ];
        }, $format);
    }

    public function exportSyllabus(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = Syllabus::all();
        return $this->exportData('syllabus_export', ['Title', 'Class', 'Subject'], $records, function($r) {
            return [
                $r->title,
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->subject ? $r->subject->name : '-'
            ];
        }, $format);
    }

    public function exportTimeTable(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = TimetableItem::with(['schoolClass', 'subject', 'faculty'])->get();
        return $this->exportData('timetable_export', ['Class', 'Subject', 'Faculty', 'Day', 'Start Time', 'End Time'], $records, function($r) {
            return [
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->subject ? $r->subject->name : '-',
                $r->faculty ? $r->faculty->name : '-',
                $r->day_of_week,
                $r->start_time,
                $r->end_time
            ];
        }, $format);
    }

    public function exportNotices(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = Notice::with(['author', 'school'])->get();
        return $this->exportData('notices_export', ['Title', 'Type', 'Author', 'School', 'Date'], $records, function($r) {
            return [
                $r->title,
                $r->type ?? '-',
                $r->author ? $r->author->name : '-',
                $r->school ? $r->school->name : '-',
                $r->created_at ? $r->created_at->format('Y-m-d') : '-'
            ];
        }, $format);
    }

    public function exportClasses(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = SchoolClass::with(['school'])->get();
        return $this->exportData('classes_export', ['Name', 'Section', 'School'], $records, function($r) {
            return [
                $r->name,
                $r->section ?? '-',
                $r->school ? $r->school->name : '-'
            ];
        }, $format);
    }

    public function exportSchools(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = School::all();
        return $this->exportData('schools_export', ['Name', 'Email', 'Phone', 'Address'], $records, function($r) {
            return [
                $r->name,
                $r->email ?? '-',
                $r->phone ?? '-',
                $r->address ?? '-'
            ];
        }, $format);
    }

    public function exportStudents(Request $request)
    {
        $format = $request->get('format', 'csv');
        $records = Student::with(['user', 'school', 'schoolClass'])->get();
        return $this->exportData('students_export', ['Name', 'Admission Number', 'Roll Number', 'School', 'Class', 'Active'], $records, function($r) {
            return [
                $r->user ? $r->user->name : '-',
                $r->admission_number ?? '-',
                $r->roll_number ?? '-',
                $r->school ? $r->school->name : '-',
                $r->schoolClass ? $r->schoolClass->name : '-',
                $r->is_active ? 'Yes' : 'No'
            ];
        }, $format);
    }
}
