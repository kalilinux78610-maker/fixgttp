<?php

namespace App\Filament\Resources\Students\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
// use Filament\Schemas\Components\Split;
use Filament\Schemas\Components\Group;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class StudentInfolist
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
                                    ->width(100)
                                    ->height(100)
                                    ->defaultImageUrl(fn ($record) => $record->user?->avatar ? asset('storage/' . $record->user->avatar) : null),
                                
                                Group::make([
                                    TextEntry::make('user.name')
                                        ->hiddenLabel()
                                        ->size(\Filament\Support\Enums\TextSize::Large)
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
                                TextEntry::make('schoolClass.name')->label('Class/Program'),
                                TextEntry::make('section'),
                                TextEntry::make('roll_number')->label('Roll Number'),
                                TextEntry::make('admission_number')->label('Admission Number'),
                                IconEntry::make('is_active')
                                    ->boolean()
                                    ->label('Active Status'),
                            ]),
                        ]),

                        Section::make('Personal Details')->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('date_of_birth')->date(),
                                TextEntry::make('gender'),
                                TextEntry::make('blood_group'),
                                TextEntry::make('address')->columnSpanFull(),
                                TextEntry::make('city'),
                                TextEntry::make('state'),
                            ])
                        ]),

                        Section::make('Parent Details')->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('father_name')->label('Father\'s Name'),
                                TextEntry::make('father_contact_number')->label('Father\'s Contact'),
                                TextEntry::make('parent_name')->label('Mother\'s Name'),
                                TextEntry::make('parent_mobile')->label('Mother\'s Contact'),
                            ])
                        ]),
                    ])->columnSpan(2),

                    Group::make([
                        Section::make('Summary')->schema([
                            TextEntry::make('created_at')->dateTime(),
                            TextEntry::make('updated_at')->dateTime(),
                            TextEntry::make('user.passport_number')->label('Passport Number'),
                            TextEntry::make('user.passport_expiry')->label('Passport Expiry')->date(),
                        ]),
                    ])->columnSpan(1),
                ]),
            ]);
    }
}
