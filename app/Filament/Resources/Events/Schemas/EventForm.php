<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->extraInputAttributes(['required' => false]) 
                            ->maxLength(255),

                        FileUpload::make('image')
                            ->label('Event Images (Max 20)')
                            ->image()
                            ->multiple()
                            ->maxFiles(20)
                            ->helperText('Max 2 mb each image, upload 20 images in total')
                            ->maxSize(20000)
                            ->directory('events')
                            ->disk('public')
                            ->extraInputAttributes(['required' => false])
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}