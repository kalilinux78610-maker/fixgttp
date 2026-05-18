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
                    ->image(),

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
                    ->image(),

                TextInput::make('description')
                    ->label('Description')
                    ->type('textarea')
                    ->maxLength(65535),
            ]);
    }
}