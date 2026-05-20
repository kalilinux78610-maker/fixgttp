<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->load(['student', 'faculty']);

        $student = $user->student;
        $faculty = $user->faculty;

        // Student/Faculty is the source of truth for institute & school
        if ($student) {
            $data['institute'] = $student->institute ?? $data['institute'] ?? 'school';
            $data['school_id'] = $student->school_id ?? $data['school_id'] ?? null;
        } elseif ($faculty) {
            $data['institute'] = $faculty->institute ?? $data['institute'] ?? 'school';
            $data['school_id'] = $faculty->school_id ?? $data['school_id'] ?? null;
        }

        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        // Update institute and school_id on linked student/faculty too
        if ($record->student) {
            $record->student->update([
                'institute' => $data['institute'] ?? $record->student->institute,
                'school_id' => $data['school_id'] ?? $record->student->school_id,
            ]);
        }
        if ($record->faculty) {
            $record->faculty->update([
                'institute' => $data['institute'] ?? $record->faculty->institute,
                'school_id' => $data['school_id'] ?? $record->faculty->school_id,
            ]);
        }

        unset($data['coordinatedSchools']);
        $record->update($data);

        return $record;
    }

    protected function afterSave(): void
    {
        $user = $this->record;

        if ($user->hasRole('National Coordinator')) {
            $data = $this->form->getRawState();
            $selectedSchools = $data['coordinated_schools'] ?? [];
            $selectedColleges = $data['coordinated_colleges'] ?? [];
            $allSelectedIds = array_filter(array_merge($selectedSchools, $selectedColleges));

            // Disassociate schools that are no longer coordinated by this user
            \App\Models\School::where('national_coordinator_id', $user->id)
                ->whereNotIn('id', $allSelectedIds)
                ->update(['national_coordinator_id' => null]);

            // Associate newly selected schools/colleges
            if (!empty($allSelectedIds)) {
                \App\Models\School::whereIn('id', $allSelectedIds)
                    ->update(['national_coordinator_id' => $user->id]);
            }
        } else {
            // If they are no longer a coordinator, remove all associations
            \App\Models\School::where('national_coordinator_id', $user->id)
                ->update(['national_coordinator_id' => null]);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

