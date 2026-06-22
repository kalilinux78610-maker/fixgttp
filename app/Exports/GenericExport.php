<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;

class GenericExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithDrawings, WithCustomStartCell, ShouldAutoSize, WithStyles, WithTitle, WithEvents, WithCustomValueBinder
{
    protected $title;
    protected $headers;
    protected $records;
    protected $rowCallback;

    public function __construct($title, $headers, $records, $rowCallback)
    {
        $this->title = ucwords(str_replace('_', ' ', $title));
        $this->headers = $headers;
        $this->records = $records;
        $this->rowCallback = $rowCallback;
    }

    public function collection()
    {
        return collect($this->records);
    }

    public function map($record): array
    {
        $mapped = call_user_func($this->rowCallback, $record);
        foreach ($mapped as &$val) {
            if (is_array($val) || is_object($val)) {
                $val = json_encode($val);
            } elseif (is_bool($val)) {
                $val = $val ? 'Yes' : 'No';
            }
        }
        return $mapped;
    }

    public function headings(): array
    {
        return $this->headers;
    }

    public function title(): string
    {
        return substr($this->title, 0, 31);
    }

    public function startCell(): string
    {
        // Start headings on row 4 to leave room for the logo and title
        return 'A4';
    }

    public function drawings()
    {
        $drawings = [];
        $logoPath = public_path('images/gttp.png');
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('GTTP Logo');
            $drawing->setDescription('GTTP Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(60);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(5); // slight padding from left edge
            $drawing->setOffsetY(5);
            $drawings[] = $drawing;
        }
        return $drawings;
    }

    public function bindValue(Cell $cell, $value)
    {
        // Prevent scientific notation for large numbers (like phone numbers)
        if (is_numeric($value) && strlen((string)$value) >= 9) {
            $cell->setValueExplicit((string)$value, DataType::TYPE_STRING);
            return true;
        }
        if (is_string($value) && preg_match('/^\+?\d{9,15}$/', $value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet)
    {
        // Change Default Font Style
        $sheet->getParent()->getDefaultStyle()->getFont()->setName('Roboto');

        $totalRecords = count($this->records);
        $exportDate = now()->format('Y-m-d H:i:s');
        $highestCol = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();

        // Make row 1 taller for logo and merge it across the top (prevents logo from being squished)
        $sheet->getRowDimension(1)->setRowHeight(65);
        $sheet->getRowDimension(2)->setRowHeight(30);

        // Full name GTTP (Row 1)
        $sheet->setCellValue('A1', 'The Global Travel and Tourism Partnership');
        $sheet->mergeCells("A1:{$highestCol}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setARGB('FF111827');
        // Align bottom so it sits flush with the title in row 2
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_BOTTOM);

        // Main Document Title (Row 2)
        $sheet->setCellValue('A2', $this->title);
        $sheet->mergeCells("A2:{$highestCol}2");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FF4B5563');
        // Align top so it sits flush with the name in row 1
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_TOP);

        // Header styles (Row 4)
        $sheet->getStyle('A4:' . $highestCol . '4')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4F46E5'], // Indigo 600
            ],
        ]);

        // Alternate row colors for data (Row 5 downwards)
        for ($row = 5; $row <= $highestRow; $row++) {
            if ($row % 2 == 0) { // even row
                $sheet->getStyle("A{$row}:{$highestCol}{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFF3F4F6'], // gray-100
                    ],
                ]);
            }
        }

        // Apply borders and left-alignment generally to all cells
        $sheet->getStyle('A4:' . $highestCol . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFD1D5DB'], // gray-300
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ]
        ]);

        // Export Date and Total Records (Bottom Left)
        $afterRow = $highestRow + 2;
        $sheet->setCellValue('A' . $afterRow, 'Export Date: ' . $exportDate);
        $sheet->getStyle('A' . $afterRow)->getFont()->setSize(10)->getColor()->setARGB('FF6B7280');
        
        $sheet->setCellValue('A' . ($afterRow + 1), 'Total Records: ' . $totalRecords);
        $sheet->getStyle('A' . ($afterRow + 1))->getFont()->setSize(10)->getColor()->setARGB('FF6B7280');

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestCol = $sheet->getHighestColumn();
                
                // Set Autofilter
                $sheet->setAutoFilter('A4:' . $highestCol . '4');

                // Freeze Pane (Freeze rows 1-4)
                $sheet->freezePane('A5');
            },
        ];
    }
}
