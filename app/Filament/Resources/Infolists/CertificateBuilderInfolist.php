<?php

namespace App\Filament\Resources\Infolists;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CertificateBuilderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Certificate Template Details')
                    ->schema([
                        Grid::make(2)->schema([
                            ImageEntry::make('thumbnail')
                                ->hiddenLabel()
                                ->width(300)
                                ->height(200)
                                ->columnSpanFull(),

                            TextEntry::make('title')
                                ->label('Template Name')
                                ->size('lg')
                                ->weight(\Filament\Support\Enums\FontWeight::Bold)
                                ->columnSpanFull(),

                            TextEntry::make('created_at')
                                ->label('Created Date')
                                ->dateTime('d M Y, h:i A')
                                ->icon('heroicon-m-calendar'),
                                
                            TextEntry::make('updated_at')
                                ->label('Last Updated')
                                ->dateTime('d M Y, h:i A')
                                ->icon('heroicon-m-clock'),
                        ]),
                    ]),
            ]);
    }
}
