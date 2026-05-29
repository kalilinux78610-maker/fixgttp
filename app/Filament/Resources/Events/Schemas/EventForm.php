<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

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

                        Select::make('year')
                            ->label('Year')
                            ->options(function () {
                                $currentYear = (int) date('Y');
                                $years = range($currentYear + 5, 2010);
                                return array_combine($years, $years);
                            })
                            ->default(date('Y'))
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->searchable(),

                        FileUpload::make('image')
                            ->label('Event Images (Max 20)')
                            ->image()
                            ->multiple()
                            ->maxFiles(20)
                            ->helperText('Max 2 mb each image, upload 20 images in total')
                            ->maxSize(2048)
                            ->directory('events')
                            ->disk('public')
                            ->extraInputAttributes(['required' => false])
                            ->required()
                            ->validationMessages([
                                'uploaded' => 'Image upload failed. Please upload a valid image under 2 MB.',
                                'maxFiles' => 'Maximum 20 images upload kari shako.',
                                'maxSize' => 'Image size 2 MB thi vadhu na hovi joie.',
                                'image' => 'Only image files allowed.',
                            ])
                    ])
                    ->columnSpanFull(),
            ]);
    }
}