<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Details')
                    ->schema([
                        Select::make('school_id')
                            ->relationship('school', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('description')
                            ->maxLength(65535),

                        DatePicker::make('date')
                            ->required(),

                        TextInput::make('location')
                            ->maxLength(255),

                        FileUpload::make('cover_image')
                            ->image()
                            ->directory('event-covers'),
                    ])
                    ->columns(2),

                Section::make('Event Gallery')
                    ->schema([
                        Repeater::make('media')
                            ->relationship('media')
                            ->schema([
                                FileUpload::make('file_path')
                                    ->image()
                                    ->required()
                                    ->directory('event-media'),

                                Select::make('type')
                                    ->options([
                                        'image' => 'Image',
                                        'video' => 'Video',
                                    ])
                                    ->default('image')
                                    ->required(),
                            ])
                            ->columns(2)
                            ->itemLabel(fn (array $state): ?string => $state['type'] ?? null),
                    ]),
            ]);
    }
}