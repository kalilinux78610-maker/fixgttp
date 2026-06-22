<?php

namespace App\Filament\Resources\Infolists;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;

class AuditLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Audit Log Details')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('user_name')
                                ->label('User')
                                ->icon('heroicon-m-user')
                                ->weight(\Filament\Support\Enums\FontWeight::Bold),
                            
                            TextEntry::make('event')
                                ->label('Action')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'created' => 'success',
                                    'updated' => 'warning',
                                    'deleted' => 'danger',
                                    default => 'gray',
                                }),
                                
                            TextEntry::make('model_type')
                                ->label('Model / Resource')
                                ->formatStateUsing(fn ($state) => class_basename($state)),
                                
                            TextEntry::make('ip_address')
                                ->label('IP Address')
                                ->icon('heroicon-m-globe-alt')
                                ->color('gray'),
                                
                            TextEntry::make('created_at')
                                ->label('Time')
                                ->dateTime('d M Y, h:i A')
                                ->icon('heroicon-m-clock'),
                        ]),
                    ]),

                Grid::make(2)->schema([
                    Section::make('Old Values')
                        ->schema([
                            TextEntry::make('old_values')
                                ->hiddenLabel()
                                ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : 'None')
                                ->html()
                                ->formatStateUsing(fn ($state) => '<pre style="white-space: pre-wrap; font-size: 0.875rem;">' . e($state ? json_encode($state, JSON_PRETTY_PRINT) : 'None') . '</pre>')
                        ])->columnSpan(1),

                    Section::make('New Values')
                        ->schema([
                            TextEntry::make('new_values')
                                ->hiddenLabel()
                                ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : 'None')
                                ->html()
                                ->formatStateUsing(fn ($state) => '<pre style="white-space: pre-wrap; font-size: 0.875rem;">' . e($state ? json_encode($state, JSON_PRETTY_PRINT) : 'None') . '</pre>')
                        ])->columnSpan(1),
                ])
            ]);
    }
}
