<?php

namespace App\Filament\Exports;

use App\Models\Certificate;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class CertificatesExport extends Exporter
{
    protected static ?string $model = Certificate::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('certificate_number')
                ->label('Certificate Number'),
            ExportColumn::make('student.name')
                ->label('Student Name'),
            ExportColumn::make('school.name')
                ->label('School Name'),
            ExportColumn::make('project.title')
                ->label('Project Title'),
            ExportColumn::make('issued_at')
                ->label('Issued At'),
            ExportColumn::make('approvedBy.name')
                ->label('Approved By'),
            ExportColumn::make('created_at')
                ->label('Created At'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your certificates export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
