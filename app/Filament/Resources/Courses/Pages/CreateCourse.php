<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\Concerns\ConfirmsUnitStructureChange;
use App\Filament\Resources\Courses\CourseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCourse extends CreateRecord
{
    use ConfirmsUnitStructureChange;

    protected static string $resource = CourseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $user = auth()->user();

        if ($user->hasRole('National Coordinator')) {
            $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
            if (!empty($schoolIds)) {
                $this->record->institutes()->syncWithoutDetaching($schoolIds);
            }
        } elseif ($user->school_id) {
            $this->record->institutes()->syncWithoutDetaching([$user->school_id]);
        }
    }
}
