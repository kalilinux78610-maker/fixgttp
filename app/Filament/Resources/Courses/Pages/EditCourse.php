<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\Concerns\ConfirmsUnitStructureChange;
use App\Filament\Resources\Courses\CourseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourse extends EditRecord
{
    use ConfirmsUnitStructureChange;

    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
            Actions\ForceDeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
