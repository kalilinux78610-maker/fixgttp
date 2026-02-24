<?php

namespace App\Filament\Resources\TimetableItems\Pages;

use App\Filament\Resources\TimetableItems\TimetableItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTimetableItem extends EditRecord
{
    protected static string $resource = TimetableItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
