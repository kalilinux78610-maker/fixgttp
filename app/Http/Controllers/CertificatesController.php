<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Common\Entity\Row;

class CertificatesController extends Controller
{
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $certificates = Certificate::with(['school', 'student', 'approvedBy'])->get();
        $columns = ['Certificate Number', 'Student', 'School', 'Approved By', 'Issued At'];

        if ($format === 'pdf') {
            $data = [
                'title' => 'Certificates Export',
                'headers' => $columns,
                'records' => $certificates,
                'rowCallback' => function($cert) {
                    return [
                        $cert->certificate_number,
                        $cert->student ? $cert->student->name : '-',
                        $cert->school ? $cert->school->name : '-',
                        $cert->approvedBy ? $cert->approvedBy->name : '-',
                        $cert->issued_at ? $cert->issued_at->format('Y-m-d H:i:s') : '-',
                    ];
                },
            ];
            $pdf = Pdf::loadView('exports.pdf', $data);
            return $pdf->download('certificates_export_' . date('Y-m-d') . '.pdf');
        }

        if ($format === 'xlsx') {
            $writer = new XlsxWriter();
            $fileName = 'certificates_export_' . date('Y-m-d') . '.xlsx';
        } else {
            $writer = new CsvWriter();
            $fileName = 'certificates_export_' . date('Y-m-d') . '.csv';
        }

        $writer->openToBrowser($fileName);
        
        $columns = ['Certificate Number', 'Student', 'School', 'Approved By', 'Issued At'];
        $writer->addRow(Row::fromValues($columns));

        foreach ($certificates as $cert) {
            $writer->addRow(Row::fromValues([
                $cert->certificate_number,
                $cert->student ? $cert->student->name : '-',
                $cert->school ? $cert->school->name : '-',
                $cert->approvedBy ? $cert->approvedBy->name : '-',
                $cert->issued_at ? $cert->issued_at->format('Y-m-d H:i:s') : '-',
            ]));
        }

        $writer->close();
        exit;
    }
}
