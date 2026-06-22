<?php

namespace App\Filament\Resources\Roles\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Role Information')->schema([
                    TextEntry::make('name')
                        ->size('lg')
                        ->weight(\Filament\Support\Enums\FontWeight::Bold),
                ]),

                Section::make('Permissions')->schema([
                    TextEntry::make('permissions.name')
                        ->label('Assigned Permissions')
                        ->badge()
                        ->formatStateUsing(function (string $state) {
                            $parts = explode('_', $state);
                            $action = array_shift($parts);
                            $module = implode(' ', $parts);
                            return ucfirst($action) . ' ' . ucwords($module);
                        })
                        ->color(fn (string $state): string => match (explode('_', $state)[0] ?? '') {
                            'view' => 'info',
                            'create' => 'success',
                            'edit' => 'warning',
                            'delete' => 'danger',
                            default => 'gray',
                        })
                        ->columns(3),
                ]),
            ]);
    }
}
