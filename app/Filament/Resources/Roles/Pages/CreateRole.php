<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Permission;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

   protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return array_filter($data, fn ($key) => !str_starts_with($key, 'permissions_'), ARRAY_FILTER_USE_KEY);
    }

    protected function afterCreate()
    {
        $data = $this->form->getRawState();
        $permissions = [];

        $this->extractPermissionIds($data, $permissions);

        $this->record->syncPermissions(Permission::whereIn('id', $permissions)->get());

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function extractPermissionIds(array $data, array &$permissions): void
    {
        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'permissions_') && is_array($value)) {
                $permissions = array_merge($permissions, $value);
            } elseif (is_array($value)) {
                $this->extractPermissionIds($value, $permissions);
            }
        }
    }
}