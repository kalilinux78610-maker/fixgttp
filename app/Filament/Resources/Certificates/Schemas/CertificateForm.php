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
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
               Select::make('school_id')
                    ->label('School')
                    ->options(function () use ($user, $isSuperAdmin) {
                        return $isSuperAdmin
                            ? School::pluck('name', 'id')
                            : School::where('id', $user->school_id)->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable()
                    ->reactive() 
                    ->afterStateUpdated(function (callable $set, $state) {
                        $set('student_id', null);
                        $set('project_id', null);
                    }),

                Select::make('student_id')
                    ->label('Student')
                    ->required()
                    ->searchable()
                    ->options(function (callable $get) use ($user, $isSuperAdmin) {
                        $schoolId = $get('school_id');
                        if (!$schoolId) {
                            return []; 
                        }

                        return $isSuperAdmin
                            ? User::role('Student')->where('school_id', $schoolId)->pluck('name', 'id')
                            : User::role('Student')->where('school_id', $schoolId)->pluck('name', 'id');
                    }),

                // Select::make('project_id')
                //     ->label('Project / Submission')
                //     ->required()
                //     ->searchable()
                //     ->options(function (callable $get) use ($user, $isSuperAdmin) {
                //         $schoolId = $get('school_id');
                //         if (!$schoolId) {
                //             return [];
                //         }

                //         return $isSuperAdmin
                //             ? Project::where('school_id', $schoolId)->pluck('title', 'id')
                //             : Project::where('school_id', $schoolId)->pluck('title', 'id');
                //     }),

                TextInput::make('certificate_number')
                    ->placeholder('Auto-generated on save')
                    ->maxLength(255),

                FileUpload::make('file_path')
                    ->label('Certificate File')
                    ->disk('public')
                    ->directory('certificates')
                    ->acceptedFileTypes(['application/pdf', 'image/*']),

               DateTimePicker::make('issued_at')
                    ->label('Issued At')
                    ->default(now())
                    ->required()
                    ->helperText('Cannot select past date/time'),

                Select::make('approved_by')
                    ->label('Approved By')
                    ->options(function () use ($user, $isSuperAdmin) {
                        return $isSuperAdmin
                            ? User::pluck('name', 'id')
                            : User::where('school_id', $user->school_id)->pluck('name', 'id');
                    })
                    ->default($user->id)
                    ->required()
                    ->searchable(),
            ]);
    }
}