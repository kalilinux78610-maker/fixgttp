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
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Role Name')
                            ->prefixIcon('heroicon-o-shield-check')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g., admin, editor, viewer'),
                    ]),

                Section::make('Permissions')
                    ->description('Assign permissions to this role')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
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

            // Hide Create, Edit, Delete for Audit Logs module as it is read-only
            if ($module === 'audit_logs' && in_array($action, ['create', 'edit', 'delete'])) {
                continue;
            }

            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }

            $grouped[$module][] = [
                'id' => $permission->id,
                'name' => $permission->name,
                'action' => ucfirst($action),
            ];
        }

        $modulesWithLabels = [];
        foreach ($grouped as $module => $perms) {
            $modulesWithLabels[] = [
                'module' => $module,
                'perms' => $perms,
                'label' => static::getModuleLabel($module),
            ];
        }

        usort($modulesWithLabels, function ($a, $b) {
            return strcasecmp($a['label'], $b['label']);
        });

        $sections = [];
        foreach ($modulesWithLabels as $item) {
            $module = $item['module'];
            $perms = $item['perms'];
            $sections[] = Grid::make(1)
                ->schema([
                    CheckboxList::make('permissions_' . $module)
                        ->label($item['label'])
                        ->options(collect($perms)->pluck('action', 'id')->toArray())
                        ->bulkToggleable()
                        ->columns(4)
                        ->dehydrated(true)
                        ->live()
                        ->afterStateUpdated(function (CheckboxList $component, $state) use ($perms) {
                            $viewPerm = collect($perms)->first(fn($p) => strtolower($p['action']) === 'view');
                            if ($viewPerm) {
                                $viewId = $viewPerm['id'];
                                if (!in_array($viewId, $state)) {
                                    $component->state([]);
                                }
                            }
                        })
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

    public static function getModuleLabel(string $module): string
    {
        if ($module === 'dashboard') {
            return 'Dashboard';
        }

        try {
            $resources = \Filament\Facades\Filament::getResources();
            
            foreach ($resources as $resource) {
                $className = class_basename($resource);
                
                // Example: StudentReportResource => student_reports
                $resourceModule = \Illuminate\Support\Str::of($className)
                    ->before('Resource')
                    ->plural()
                    ->snake()
                    ->toString();

                if ($resourceModule === $module) {
                    // Try plural model label first, then navigation label
                    if (method_exists($resource, 'getPluralModelLabel') && !empty($resource::getPluralModelLabel())) {
                        return ucfirst($resource::getPluralModelLabel());
                    }
                    if (method_exists($resource, 'getNavigationLabel') && !empty($resource::getNavigationLabel())) {
                        return ucfirst($resource::getNavigationLabel());
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback in case Filament is not initialized or throws exception
        }

        return \Illuminate\Support\Str::headline($module);
    }
}