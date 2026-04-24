<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificatesController extends Controller
{
    public function export()
    {
        $fileName = 'certificates_export_' . date('Y-m-d') . '.csv';
        $certificates = Certificate::with(['school', 'student',  'approvedBy'])->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Certificate Number', 'Student', 'School', 'Approved By', 'Issued At');

        $callback = function() use($certificates, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($certificates as $cert) {
                fputcsv($file, [
                    $cert->certificate_number,
                    $cert->student ? $cert->student->name : '-',
                    $cert->school ? $cert->school->name : '-',
                    // $cert->project ? $cert->project->name : '-',
                    $cert->approvedBy ? $cert->approvedBy->name : '-',
                    $cert->issued_at ? $cert->issued_at->format('Y-m-d H:i:s') : '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
