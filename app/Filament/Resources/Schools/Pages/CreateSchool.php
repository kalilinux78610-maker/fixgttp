<?php

namespace App\Filament\Resources\Schools\Pages;

use App\Filament\Resources\Schools\SchoolResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateSchool extends CreateRecord
{
    protected static string $resource = SchoolResource::class;

    protected ?string $subheading = 'Create and manage educational institutions.';

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return 'Create Institute';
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

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()->hasRole('National Coordinator')) {
            $data['national_coordinator_id'] = auth()->id();
        }

        if (isset($data['principal'])) {
            $this->principalData = $data['principal'];
            unset($data['principal']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        if (!empty($this->principalData)) {
            $user = User::create(array_merge($this->principalData, [
                'school_id' => $this->record->id,
            ]));

            $user->assignRole('Principal');

            $this->record->update([
                'principal_id' => $user->id
            ]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}