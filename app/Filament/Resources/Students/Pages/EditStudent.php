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

        $institute = $data['institute'] ?? $record->user?->institute ?? 'school';

        if ($institute === 'college') {
            $data['class_id'] = null;
            $data['section'] = null;
        } elseif ($institute === 'school') {
            $data['program'] = null;
            $data['department'] = null;
            $data['semester'] = null;
            
            if (isset($data['class_group']) && isset($data['section'])) {
                $parts = explode('|', $data['class_group']);
                if (count($parts) === 2) {
                    $cls = \App\Models\SchoolClass::where('institute', 'school')
                        ->where('school_id', $data['school_id'] ?? $record->school_id)
                        ->where('name', $parts[0])
                        ->where('academic_year', $parts[1])
                        ->where('section', $data['section'])
                        ->first();
                    if ($cls) {
                        $data['class_id'] = $cls->id;
                    }
                }
            }
        }

        unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['is_alumni'], $data['class_group']);
        $record->update($data);

        return $record;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getForms(): array
    {
        return [
            'form' => $this->makeForm()
                ->schema($this->getFormSchema())
                ->model($this->getModel())
                ->statePath('data')
                ->extraAttributes(['novalidate' => true]), 
        ];
    }
}
