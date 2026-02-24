<?php

namespace App\Filament\Resources\TimetableItems\Pages;

use App\Filament\Resources\TimetableItems\TimetableItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTimetableItems extends ListRecords
{
    protected static string $resource = TimetableItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
