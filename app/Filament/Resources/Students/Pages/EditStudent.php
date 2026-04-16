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
            $record->user->update([
                'name' => array_key_exists('name', $data) ? $data['name'] : $record->user->name,
                'email' => array_key_exists('email', $data) ? $data['email'] : $record->user->email,
                'passport_number' => array_key_exists('passport_number', $data) ? $data['passport_number'] : $record->user->passport_number,
                'passport_expiry' => array_key_exists('passport_expiry', $data) ? $data['passport_expiry'] : $record->user->passport_expiry,
                'is_alumni' => array_key_exists('is_alumni', $data) ? $data['is_alumni'] : $record->user->is_alumni,
            ]);
        }

        unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['is_alumni']);
        $record->update($data);

        return $record;
    }
}
