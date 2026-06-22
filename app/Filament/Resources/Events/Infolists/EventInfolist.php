<?php

namespace App\Filament\Resources\Events\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;

class EventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Event Details')->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('title')
                            ->size('lg')
                            ->weight(\Filament\Support\Enums\FontWeight::Bold),
                        TextEntry::make('year')
                            ->badge(),
                    ]),
                ]),

                Section::make('Event Images')->schema([
                    ImageEntry::make('image')
                        ->hiddenLabel()
                        ->height(150)
                        ->width(150)
                        ->stacked()
                        ->limit(10)
                        ->limitedRemainingText(size: 'lg'),
                ]),
            ]);
    }
}
