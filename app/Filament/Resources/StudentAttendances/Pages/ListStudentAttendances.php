<?php

namespace App\Filament\Resources\StudentAttendances\Pages;

use App\Filament\Resources\StudentAttendances\StudentAttendanceResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListStudentAttendances extends ListRecords
{
    protected static string $resource = StudentAttendanceResource::class;
     protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
