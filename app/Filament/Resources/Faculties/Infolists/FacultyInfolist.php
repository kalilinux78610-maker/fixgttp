<?php

namespace App\Filament\Resources\Faculties\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class FacultyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Grid::make(['default' => 1, 'md' => 3])->schema([
                    Grid::make(1)->schema([
                        Section::make([
                            Group::make([
                                ImageEntry::make('image')
                                    ->hiddenLabel()
                                    ->circular()
                                    ->size(100)
                                    ->defaultImageUrl(fn ($record) => $record->user?->avatar ? asset('storage/' . $record->user->avatar) : null),
                                
                                Group::make([
                                    TextEntry::make('user.name')
                                        ->hiddenLabel()
                                        ->size(TextEntry\TextEntrySize::Large)
                                        ->weight(FontWeight::Bold),
                                    TextEntry::make('user.email')
                                        ->hiddenLabel()
                                        ->icon('heroicon-m-envelope')
                                        ->color('gray'),
                                    TextEntry::make('user.phone')
                                        ->hiddenLabel()
                                        ->icon('heroicon-m-phone')
                                        ->color('gray'),
                                ])->columnSpan(2),
                            ])->columns(3),
                        ]),

                        Section::make('Academic Details')->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('school.name')->label('Institute'),
                                TextEntry::make('roll_number')->label('Faculty Number'),
                                IconEntry::make('is_active')
                                    ->boolean()
                                    ->label('Active Status'),
                            ]),
                        ]),

                        Section::make('Personal Details')->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('date_of_birth')->date(),
                                TextEntry::make('gender')
                                    ->formatStateUsing(fn(string $state) => ucfirst($state)),
                                TextEntry::make('blood_group'),
                                TextEntry::make('address')->columnSpanFull(),
                                TextEntry::make('city'),
                                TextEntry::make('state'),
                            ])
                        ]),
                    ])->columnSpan(2),

                    Group::make([
                        Section::make('Summary')->schema([
                            TextEntry::make('created_at')->dateTime(),
                            TextEntry::make('updated_at')->dateTime(),
                            TextEntry::make('user.passport_number')->label('Passport Number')->placeholder('-'),
                            TextEntry::make('user.passport_expiry')->label('Passport Expiry')->date()->placeholder('-'),
                        ]),
                    ])->columnSpan(1),
                ]),
            ]);
    }
}
