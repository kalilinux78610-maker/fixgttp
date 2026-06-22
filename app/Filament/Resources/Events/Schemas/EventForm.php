<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use App\Filament\Support\FileUploadLimits;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Details')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->prefixIcon('heroicon-o-document-text')
                            ->required()
                            ->extraInputAttributes(['required' => false]) 
                            ->maxLength(255),

                        Select::make('year')
                            ->label('Year')
                            ->prefixIcon('heroicon-o-calendar')
                            ->options(function () {
                                $currentYear = (int) date('Y');
                                $years = range($currentYear + 5, 2010);
                                $options = [];
                                foreach ($years as $y) {
                                    $options[(string)$y] = (string)$y;
                                }
                                return $options;
                            })
                            ->default((string)date('Y'))
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->searchable(),

                        FileUpload::make('image')
                            ->label('Event Images (Max 20)')
                            ->image()
                            ->multiple()
                            ->maxFiles(20)
                            ->maxParallelUploads(3)
                            ->helperText('Up to 2 MB per image (20 total). Uploads finish immediately; images are optimized in the background after you save.')
                            ->maxSize(FileUploadLimits::IMAGE_KB)
                            ->disk(config('image-upload.temp_disk'))
                            ->directory(config('image-upload.temp_directory'))
                            ->visibility('private')
                            ->uploadingMessage('Uploading image…')
                            ->extraInputAttributes(['required' => false])
                            ->required()
                            ->validationMessages([
                                ...FileUploadLimits::imageMessages(),
                                'maxFiles' => 'You may upload a maximum of 20 images.',
                            ])
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
