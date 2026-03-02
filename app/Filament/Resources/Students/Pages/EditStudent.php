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

        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        $record->update($data);

        if ($record->user) {
            $record->user->update([
                'name' => $data['name'] ?? $record->user->name,
                'email' => $data['email'] ?? $record->user->email,
            ]);
        }

        return $record;
    }}
