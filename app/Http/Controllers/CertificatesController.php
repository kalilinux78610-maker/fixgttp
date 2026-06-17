<?php

namespace App\Http\Controllers;

use Modules\CertificateBuilder\App\Models\Certificate;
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
        
        $query = Certificate::with(['school', 'student', 'approvedBy']);

        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('sub_title', 'like', "%{$search}%");
            });
        }

        $rawFilters = $request->get('filters');
        $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
        if ($filters) {
            if (!empty($filters['school_id']['value'])) {
                $query->where('school_id', $filters['school_id']['value']);
            }
            if (!empty($filters['student_id']['value'])) {
                $query->where('student_id', $filters['student_id']['value']);
            }
        }

        $certificates = $query->get();

        $allColumns = [
            'background'  => ['label' => 'Background',  'value' => fn($r) => $r->background ?? '-'],
            'title'       => ['label' => 'Title',       'value' => fn($r) => $r->title ?? '-'],
            'sub_title'   => ['label' => 'Sub Title',   'value' => fn($r) => $r->sub_title ?? '-'],
            'signature'   => ['label' => 'Signature',   'value' => fn($r) => $r->signature ?? '-'],
            'description' => ['label' => 'Description', 'value' => fn($r) => $r->description ?? '-'],
        ];

        $defaultVisibleKeys = ['background', 'title', 'sub_title', 'signature', 'description'];
        $requestedCols = $request->get('columns');
        $activeKeys = $requestedCols
            ? explode(',', $requestedCols)
            : $defaultVisibleKeys;

        $selectedColumns = array_filter(
            $allColumns,
            fn($key) => in_array($key, $activeKeys),
            ARRAY_FILTER_USE_KEY
        );

        $headers    = array_column($selectedColumns, 'label');
        $valuesFns  = array_column($selectedColumns, 'value');

        if ($format === 'pdf') {
            $data = [
                'title' => 'Certificates Export',
                'headers' => $headers,
                'records' => $certificates,
                'rowCallback' => function($cert) use ($valuesFns) {
                    return array_map(fn($fn) => $fn($cert), $valuesFns);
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
        
        $writer->addRow(Row::fromValues($headers));

        foreach ($certificates as $cert) {
            $writer->addRow(Row::fromValues(
                array_map(fn($fn) => $fn($cert), $valuesFns)
            ));
        }

        $writer->close();
        exit;
    }
}
