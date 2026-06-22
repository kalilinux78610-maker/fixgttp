<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use App\Filament\Support\FileUploadLimits;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Institute Profile')
                    ->description('Basic information about the school or college.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('institute')
                            ->label('Institute')
                            ->prefixIcon('heroicon-o-academic-cap')
                            ->options([
                                'school' => 'School',
                                'college' => 'College',
                            ])
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->live()
                            ->rules([
                                fn($record) => function (string $attribute, $value, \Closure $fail) use ($record) {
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
                            ->label(fn($get) => $get('institute') === 'college'
                                ? 'College Name'
                                : 'School Name')
                            ->prefixIcon('heroicon-o-building-office-2')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->maxLength(255),

                        TextInput::make('code')
                            ->label(fn($get) => $get('institute') === 'college'
                                ? 'College Code'
                                : 'School Code')
                            ->prefixIcon('heroicon-o-qr-code')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->unique(ignoreRecord: true, modifyRuleUsing: function (\Illuminate\Validation\Rules\Unique $rule, $get) {
                                return $rule->where('institute', $get('institute'));
                            })
                            ->maxLength(50)
                            ->rule('regex:/^[A-Za-z0-9]+$/')
                            ->validationMessages([
                                'regex' => 'Only letters and numbers are allowed.',
                            ]),
                    ]),

                Section::make('Contact Details')
                    ->description('Contact numbers and address.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->label('Address')
                            ->prefixIcon('heroicon-o-map-pin')
                            ->extraInputAttributes(['required' => false])
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('phone')
                            ->label('Phone')
                            ->prefixIcon('heroicon-o-phone')
                            ->tel()
                            ->extraInputAttributes(['required' => false])
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->minLength(10)
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/')
                            ->helperText('Enter a 10-digit phone number'),

                        TextInput::make('email')
                            ->label('Email')
                            ->prefixIcon('heroicon-o-envelope')
                            ->email()
                            ->maxLength(255),
                    ]),

                Section::make('Media & Status')
                    ->description('Upload institute logo and manage status.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('school-logos')
                            ->visibility('public')
                            ->maxSize(FileUploadLimits::IMAGE_KB)
                            ->helperText('Maximum file size: 2 MB')
                            ->validationMessages(FileUploadLimits::imageMessages())
                            ->columnSpanFull(),

                        Toggle::make('is_active')->onColor('success')->offColor('danger')
                            ->label('Active')
                            ->default(true),
                    ]),
            ]);
    }
}
