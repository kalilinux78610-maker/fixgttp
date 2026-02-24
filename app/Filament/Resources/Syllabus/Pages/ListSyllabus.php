<?php

namespace App\Filament\Resources\Syllabus\Pages;

use App\Filament\Resources\Syllabus\SyllabusResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListSyllabus extends ListRecords
{
    protected static string $resource = SyllabusResource::class;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
