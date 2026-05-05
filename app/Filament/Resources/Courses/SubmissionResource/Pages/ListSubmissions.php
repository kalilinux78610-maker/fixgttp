<?php

namespace App\Filament\Resources\Courses\SubmissionResource\Pages;

use App\Filament\Resources\Courses\SubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListSubmissions extends ListRecords
{
    protected static string $resource = SubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
