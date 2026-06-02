<?php

namespace App\Filament\Resources\SchoolClasses\Pages;

use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchoolClass extends EditRecord
{
    protected static string $resource = SchoolClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (\App\Models\SchoolClass $record) => $record->students()->exists() || $record->hasFaculties())
                ->before(function ($action, \App\Models\SchoolClass $record) {
                    if ($record->students()->exists() || $record->hasFaculties()) {
                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Cannot delete class')
                            ->body('This class cannot be deleted because it has associated students or faculties.')
                            ->send();
                        
                        $action->halt();
                    }
                }),
        ];
    }
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    } 
}
