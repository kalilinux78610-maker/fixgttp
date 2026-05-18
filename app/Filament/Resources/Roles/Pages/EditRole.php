<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;
use Spatie\Permission\Models\Permission;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

  protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return array_filter($data, fn ($key) => !str_starts_with($key, 'permissions_'), ARRAY_FILTER_USE_KEY);
    }

    protected function afterSave()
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
     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}