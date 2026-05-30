<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;
use App\Models\Project;
use App\Filament\Support\FileUploadLimits;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
      
        return $schema
            ->components([
                FileUpload::make('background')
                    ->label('Background Image')
                    ->disk('public')
                    ->directory('certificate-background')
                    ->image()
                    ->maxSize(FileUploadLimits::IMAGE_KB)
                    ->helperText('Maximum file size: 2 MB')
                    ->validationMessages(FileUploadLimits::imageMessages()),

                TextInput::make('title')
                    ->label('Title')
                    ->maxLength(255),

                TextInput::make('sub_title')
                    ->label('Sub Title')
                    ->maxLength(255),

                FileUpload::make('signature')
                    ->label('Signature Image')
                    ->disk('public')
                    ->directory('certificate-signature')
                    ->image()
                    ->maxSize(FileUploadLimits::IMAGE_KB)
                    ->helperText('Maximum file size: 2 MB')
                    ->validationMessages(FileUploadLimits::imageMessages()),

                TextInput::make('description')
                    ->label('Description')
                    ->type('textarea')
                    ->maxLength(65535),
            ]);
    }
}