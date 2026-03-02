<?php

namespace App\Filament\Resources\TimetableItems\Pages;

use App\Filament\Resources\TimetableItems\TimetableItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTimetableItem extends CreateRecord
{
    protected static string $resource = TimetableItemResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
