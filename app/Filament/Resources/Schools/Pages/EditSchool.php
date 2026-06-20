<?php

namespace App\Filament\Resources\Schools\Pages;

use App\Filament\Resources\Schools\SchoolResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;

class EditSchool extends EditRecord
{
    protected static string $resource = SchoolResource::class;

    protected ?string $subheading = 'Manage and update educational institution details.';

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return 'Edit Institute';
    }

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return '1400px';
    }

    public function hasStickyFormActions(): bool
    {
        return true;
    }

    protected array $principalData = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record->principal) {
            $data['principal'] = $this->record->principal->toArray();
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['principal'])) {
            $this->principalData = $data['principal'];
            unset($data['principal']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if (!empty($this->principalData)) {
            if ($this->record->principal) {
                $this->record->principal->update(array_merge($this->principalData, [
                    'school_id' => $this->record->id
                ]));
                $this->record->principal->assignRole('Principal');
            } else {
                $user = $this->record->principal()->create(array_merge($this->principalData, [
                    'school_id' => $this->record->id
                ]));
                $user->assignRole('Principal');
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (\App\Models\School $record) => $record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists())
                ->before(function ($action, \App\Models\School $record) {
                    if ($record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists()) {
                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Cannot delete institute')
                            ->body('This institute cannot be deleted because it has associated students, faculties, or classes.')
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