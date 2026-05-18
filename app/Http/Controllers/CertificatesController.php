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
        $columns = ['background','title','sub_title','signature','description'];

        if ($format === 'pdf') {
            $data = [
                'title' => 'Certificates Export',
                'headers' => $columns,
                'records' => $certificates,
                'rowCallback' => function($cert) {
                    return [
                        $cert->background,
                        $cert->title,
                        $cert->sub_title,
                        $cert->signature,
                        $cert->description,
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
        
        $columns = ['background','title','sub_title','signature','description'];
        $writer->addRow(Row::fromValues($columns));

        foreach ($certificates as $cert) {
            $writer->addRow(Row::fromValues([
                $cert->background,
                $cert->title,
                $cert->sub_title,
                $cert->signature,
                $cert->description,
            ]));
        }

        $writer->close();
        exit;
    }
}
