<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use App\Models\Course;
use App\Models\User;
use App\Filament\Support\FileUploadLimits;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Certificate Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('certificate_number')
                                ->label('Certificate Number')
                                ->placeholder('Auto-generated on save')
                                ->dehydrated(false),

                            TextInput::make('academic_year')
                                ->label('Academic Year')
                                ->placeholder('e.g. 2024-25')
                                ->maxLength(20),

                            Select::make('student_id')
                                ->label('Student / Participant Name')
                                ->options(
                                    User::role('Student')
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->toArray()
                                )
                                ->searchable()
                                ->preload()
                                ->live()
                                ->required(),

                            Select::make('course_ids')
                                ->label('Course Name')
                                ->multiple()
                                ->options(Course::orderBy('title')->pluck('title', 'id')->toArray())
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    if ($state && count($state) === 1) {
                                        $course = Course::find(reset($state));
                                        if ($course) {
                                            $set('course_name', $course->title);
                                            $set('type', 'Completion');
                                        }
                                    }
                                }),

                            // TextInput::make('course_name')
                            //     ->label('Course Name (Stored)')
                            //     ->placeholder('Auto-filled when course is selected')
                            //     ->maxLength(255),

                            Select::make('type')
                                ->label('Certificate Type')
                                ->options([
                                    'Completion'     => 'Completion',
                                    'Participation'  => 'Participation',
                                    'Appreciation'   => 'Appreciation',
                                    'Achievement'    => 'Achievement',
                                    'Excellence'     => 'Excellence',
                                ])
                                ->required(),

                            DatePicker::make('issued_at')
                                ->label('Issue Date')
                                ->default(now())
                                ->required(),
                        ]),
                    ]),

                Section::make('Certificate Content')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Title')
                                ->maxLength(255),

                            TextInput::make('sub_title')
                                ->label('Sub Title')
                                ->maxLength(255),

                            Textarea::make('description')
                                ->label('Description')
                                ->columnSpanFull()
                                ->maxLength(65535),
                        ]),
                    ]),

                Section::make('Background & Authorized Signatures')
                    ->schema([
                        Grid::make(3)->schema([
                            FileUpload::make('background')
                                ->label('Background Image')
                                ->disk('public')
                                ->directory('certificate-background')
                                ->image()
                                ->maxSize(FileUploadLimits::IMAGE_KB)
                                ->helperText('Maximum file size: 2 MB')
                                ->validationMessages(FileUploadLimits::imageMessages()),

                            FileUpload::make('signature')
                                ->label('Authorized Signature 1')
                                ->disk('public')
                                ->directory('certificate-signature')
                                ->image()
                                ->maxSize(FileUploadLimits::IMAGE_KB)
                                ->helperText('Maximum file size: 2 MB')
                                ->validationMessages(FileUploadLimits::imageMessages()),

                            FileUpload::make('signature_2')
                                ->label('Authorized Signature 2')
                                ->disk('public')
                                ->directory('certificate-signature')
                                ->image()
                                ->maxSize(FileUploadLimits::IMAGE_KB)
                                ->helperText('Maximum file size: 2 MB')
                                ->validationMessages(FileUploadLimits::imageMessages()),
                        ])
                    ])
            ]);
    }
}