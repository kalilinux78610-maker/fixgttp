<?php

namespace App\Filament\Resources\Faculties\Pages;

use App\Filament\Resources\Faculties\FacultyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFaculty extends EditRecord
{
    protected static string $resource = FacultyResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $faculty = $this->record;

        $data['name']  = $faculty->user?->name;
        $data['email'] = $faculty->user?->email;
        $data['passport_number'] = $faculty->user?->passport_number;
        $data['passport_expiry'] = $faculty->user?->passport_expiry;

        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        if ($record->user) {
            $userPayload = [
                'name'    => $data['name']  ?? $record->user->name,
                'email'   => $data['email'] ?? $record->user->email,
                'passport_expiry' => $data['passport_expiry'] ?? $record->user->passport_expiry,
                'institute' => $data['institute'] ?? $record->user->institute,
                'school_id' => $data['school_id'] ?? $record->user->school_id,
            ];

            // Only update passport_number if it actually changed
            $newPassport = $data['passport_number'] ?? null;
            if ($newPassport && $newPassport !== $record->user->passport_number) {
                $userPayload['passport_number'] = $newPassport;
            }

            $record->user->update($userPayload);
        }

        unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry']);
        $record->update($data);

        return $record;
    }

    protected function afterSave(): void
    {
        if ($this->record->image && str_starts_with($this->record->image, 'temp-uploads/')) {
            dispatch(new \App\Jobs\ProcessImageUpload($this->record, 'image', $this->record->image, 'public', 'faculty-images', 'public'))->afterResponse();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
