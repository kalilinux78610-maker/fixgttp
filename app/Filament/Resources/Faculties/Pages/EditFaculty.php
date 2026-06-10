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

        $newPassport = $data['passport_number'] ?? null;
        if ($newPassport && $newPassport !== $record->user->passport_number) {
            $userPayload['passport_number'] = $newPassport;
        }

        $record->user->update($userPayload);
    }

    $institute = $data['institute'] ?? $record->institute ?? 'school';

    if ($institute === 'school') {
        $data['department'] = null;
        $data['program'] = null;
        $data['semester'] = null;

        if (!empty($data['class_assignments'])) {
            $classIds = [];
            $allSections = [];
            foreach ($data['class_assignments'] as $assignment) {
                if (empty($assignment['class_group']) || empty($assignment['section'])) continue;
                $parts = explode('|', $assignment['class_group']);
                if (count($parts) === 2) {
                    $ids = \App\Models\SchoolClass::where('institute', 'school')
                        ->where('school_id', $data['school_id'] ?? $record->school_id)
                        ->where('name', $parts[0])
                        ->where('academic_year', $parts[1])
                        ->where('section', $assignment['section'])
                        ->pluck('id')->toArray();
                    $classIds = array_merge($classIds, $ids);
                    $allSections[] = $assignment['section'];
                }
            }
            $data['class_id'] = array_values(array_unique($classIds));
            $data['section'] = array_values(array_unique($allSections));
        }
    }
    if ($institute === 'college') {
        $data['class_id'] = null;
        $data['section'] = null;
    }

    unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['class_assignments']);

    $record->update($data);

    return $record;
}
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->visible(fn () => auth()->user()->can('delete_faculties')), 
        ];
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
