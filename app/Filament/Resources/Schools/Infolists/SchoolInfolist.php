<?php

namespace App\Filament\Resources\Schools\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;

class SchoolInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Institute Profile')->schema([
                    ImageEntry::make('logo')
                        ->hiddenLabel()
                        ->size(100)
                        ->circular()
                        ->defaultImageUrl(fn ($record) => asset('images/default-school-logo.png')), // Optional default image
                    Grid::make(2)->schema([
                        TextEntry::make('institute')
                            ->label('Institute Type')
                            ->formatStateUsing(fn(string $state) => ucfirst($state))
                            ->badge(),
                        TextEntry::make('name')
                            ->label('Name')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->weight(\Filament\Support\Enums\FontWeight::Bold),
                        TextEntry::make('code')
                            ->label('Code')
                            ->fontFamily('mono'),
                        IconEntry::make('is_active')
                            ->boolean()
                            ->label('Active Status'),
                    ]),
                ]),

                Section::make('Contact Details')->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('phone')
                            ->icon('heroicon-m-phone'),
                        TextEntry::make('email')
                            ->icon('heroicon-m-envelope')
                            ->placeholder('No email provided'),
                        TextEntry::make('address')
                            ->icon('heroicon-m-map-pin')
                            ->columnSpanFull(),
                    ])
                ]),
            ]);
    }
}
