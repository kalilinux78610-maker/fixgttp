<?php

namespace App\Filament\Resources\Users\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Profile Information')->schema([
                    ImageEntry::make('avatar')
                        ->hiddenLabel()
                        ->height(100)
                        ->width(100)
                        ->circular()
                        ->defaultImageUrl(fn () => asset('images/default-avatar.png')),
                    Grid::make(2)->schema([
                        TextEntry::make('name')
                            ->size('lg')
                            ->weight(\Filament\Support\Enums\FontWeight::Bold),
                        TextEntry::make('email')
                            ->icon('heroicon-m-envelope'),
                        TextEntry::make('phone')
                            ->icon('heroicon-m-phone'),
                        TextEntry::make('passport_number'),
                        TextEntry::make('passport_expiry')
                            ->date('d/m/Y'),
                        IconEntry::make('is_active')
                            ->boolean()
                            ->label('Active Status'),
                    ]),
                ]),

                Section::make('Role & Assignments')->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('roles.name')
                            ->label('Roles')
                            ->badge(),
                        TextEntry::make('school.name')
                            ->label('Assigned Institute')
                            ->visible(fn ($record) => !empty($record->school_id)),
                        
                        TextEntry::make('coordinatedSchools.name')
                            ->label('Coordinated Institutes')
                            ->badge()
                            ->visible(fn ($record) => $record->hasRole('National Coordinator') && $record->coordinatedSchools()->exists()),
                    ]),
                ]),
            ]);
    }
}
