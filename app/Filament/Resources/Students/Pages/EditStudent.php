<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Resources\Pages\EditRecord;

class EditStudent extends EditRecord
{
    protected static string $resource = StudentResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $student = $this->record;

        $data['name']  = $student->user?->name;
        $data['email'] = $student->user?->email;
        $data['passport_number'] = $student->user?->passport_number;
        $data['passport_expiry'] = $student->user?->passport_expiry;
        $data['is_alumni'] = $student->user?->is_alumni;

        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        if ($record->user) {
            $userPayload = [
                'name'            => $data['name']           ?? $record->user->name,
                'email'           => $data['email']          ?? $record->user->email,
                'passport_expiry' => $data['passport_expiry'] ?? $record->user->passport_expiry,
                'is_alumni'       => $data['is_alumni']      ?? $record->user->is_alumni,
                'institute'       => $data['institute']      ?? $record->user->institute,
                'school_id'       => $data['school_id']      ?? $record->user->school_id,
            ];

            // Only update passport_number if it actually changed to avoid unique constraint error
            $newPassport = $data['passport_number'] ?? null;
            if ($newPassport && $newPassport !== $record->user->passport_number) {
                $userPayload['passport_number'] = $newPassport;
            }

            $record->user->update($userPayload);
        }

        unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['is_alumni']);
        $record->update($data);

        return $record;
    }

    protected function afterSave(): void
    {
        if ($this->record->image && str_starts_with($this->record->image, 'temp-uploads/')) {
            dispatch(new \App\Jobs\ProcessImageUpload($this->record, 'image', $this->record->image, 'public', 'student-images', 'public'))->afterResponse();
        }
    }
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
