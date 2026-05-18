<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

class SchoolForm
{
   public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            Select::make('institute')
                ->label('Institute')
                ->options([
                    'school' => 'School',
                    'college' => 'College',
                ])
                ->required()
                ->live()
                ->rules([
                    fn ($record) => function (string $attribute, $value, \Closure $fail) use ($record) {
                        if (!$record) {
                            return;
                        }

                        if ($record->institute === $value) {
                            return;
                        }

                        $hasStudents = \App\Models\Student::where('school_id', $record->id)->exists();
                        $hasFaculties = \App\Models\Faculty::where('school_id', $record->id)->exists();

                        if ($hasStudents || $hasFaculties) {
                            $fail('Sorry, these institutes are linked with students or faculties, so they cannot be changed.');
                        }
                    }
                ]),
                
            TextInput::make('name')
                ->label(fn ($get) => $get('institute') === 'college'
                    ? 'College Name'
                    : 'School Name')
                ->required()
                ->maxLength(255),

            TextInput::make('code')
                ->label('School Code')
                ->required(fn ($get) => $get('institute') !== 'college')
                ->hidden(fn ($get) => $get('institute') === 'college')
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