<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Role Name')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g., admin, editor, viewer'),
                    ]),

                Section::make('Permissions')
                    ->description('Assign permissions to this role')
                    ->schema([
                        ...static::getPermissionSections(),
                    ])->columnSpan(2)
            ]);
    }

    public static function getPermissionSections(): array
    {
        $permissions = Permission::all();
        $grouped = [];

        foreach ($permissions as $permission) {
            $parts = explode('_', $permission->name);
            $action = array_shift($parts);
            $module = implode('_', $parts);

            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }

            $grouped[$module][] = [
                'id' => $permission->id,
                'name' => $permission->name,
                'action' => ucfirst($action),
            ];
        }

        $sections = [];
        foreach ($grouped as $module => $perms) {
            $sections[] = Grid::make(1)
                ->schema([
                    CheckboxList::make('permissions_' . $module)
                        ->label(\Str::headline($module))
                        ->options(collect($perms)->pluck('action', 'id')->toArray())
                        ->bulkToggleable()
                        ->columns(4)
                        ->dehydrated(true)
                        ->afterStateHydrated(function (CheckboxList $component, ?Model $record) use ($perms) {
                            if (!$record) return;
                            
                            $modulePermissionIds = array_column($perms, 'id');
                            $selected = $record->permissions()
                                ->whereIn('id', $modulePermissionIds)
                                ->pluck('id')
                                ->toArray();
                                
                            $component->state($selected);
                        }),
                ])->columnSpan(1);
        }

        return $sections;
    }
}