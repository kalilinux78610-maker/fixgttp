<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;

class SchoolForm
{
   public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            TextInput::make('name')
                ->label('School Name')
                ->required()
                ->maxLength(255),

            TextInput::make('code')
                ->label('School Code')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(50),

            TextInput::make('address')
                ->label('Address')
                ->required()
                ->maxLength(255),

            TextInput::make('phone')
                ->label('Phone')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->minLength(10)
                    ->maxLength(10)
                    ->regex('/^[0-9]{10}$/') 
                    ->helperText('Enter a 10-digit phone number'),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->maxLength(255),

            FileUpload::make('logo')
                ->label('Logo')
                ->image()
                ->disk('public')
                ->directory('school-logos')
                ->visibility('public'),

            Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
}
}