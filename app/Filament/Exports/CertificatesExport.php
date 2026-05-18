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
            ExportColumn::make('background')
                ->label('Background'),
            ExportColumn::make('title')
                ->label('Title'),
            ExportColumn::make('sub_title')
                ->label('Sub Title'),
            ExportColumn::make('signature')
                ->label('Signature'),
            ExportColumn::make('description')
                ->label('Description'),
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
