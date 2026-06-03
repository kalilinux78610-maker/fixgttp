<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;
use App\Models\Project;
use App\Models\Course;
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
                            Select::make('course_ids')
                                ->label('Courses')
                                ->multiple()
                                ->options(Course::pluck('title', 'id')->toArray())
                                ->searchable(),
                                
                            Select::make('type')
                                ->label('Certificate Type')
                                ->options([
                                    'Completion' => 'Completion',
                                    'Participation' => 'Participation',
                                    'Appreciation' => 'Appreciation',
                                    'Achievement' => 'Achievement',
                                    'Excellence' => 'Excellence',
                                ]),
                                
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

                Section::make('Media & Signatures')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('background')
                                ->label('Background Image')
                                ->disk('public')
                                ->directory('certificate-background')
                                ->image()
                                ->maxSize(FileUploadLimits::IMAGE_KB)
                                ->helperText('Maximum file size: 2 MB')
                                ->validationMessages(FileUploadLimits::imageMessages()),

                            FileUpload::make('signature')
                                ->label('Signature Image')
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