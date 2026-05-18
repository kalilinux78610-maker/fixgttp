<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([

                Select::make('institute')
                    ->label('Institute')
                    ->options([
                        'school' => 'School',
                        'college' => 'College',
                    ])
                    ->default('school')
                    ->required()
                    ->live(),

                Select::make('school_id')
                    ->label(fn($get) => $get('institute') === 'college'
                        ? 'College'
                        : 'School')
                    ->options(function ($get) use ($isSuperAdmin, $user) {

                        $query = School::query()
                            ->whereNotNull('name');

                        if ($get('institute')) {
                            $query->where('institute', $get('institute'));
                        }

                       
                        if (!$isSuperAdmin) {
                            $query->where('id', $user->school_id);
                        }

                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),

                // Only for School
                Select::make('class_id')
                    ->label('Class')
                    ->options(function () {
                        return \App\Models\SchoolClass::where('institute', 'school')
                            ->pluck('name', 'id')
                            ->filter()
                            ->toArray();
                    })
                    ->live()
                    ->required(fn($get) => $get('institute') === 'school')
                    ->hidden(fn($get) => $get('institute') === 'college')
                    ->searchable()
                    ->preload(),

               Select::make('section')
                    ->label('Section')
                    ->options(function ($get) {

                        if (blank($get('class_id'))) {
                            return [];
                        }

                        return \App\Models\SchoolClass::where('id', $get('class_id'))
                            ->whereNotNull('section')
                            ->pluck('section', 'section')
                            ->toArray();
                    })
                    ->required(fn ($get) =>
                        $get('institute') === 'school'
                    )
                    ->hidden(fn ($get) =>
                        $get('institute') === 'college' || blank($get('class_id'))
                    )
                    ->searchable()
                    ->preload()
                    ->live(),
                TextInput::make('name')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(
                        table: 'users',
                        column: 'email',
                        ignorable: fn($record) => $record?->user
                    ),

                TextInput::make('passport_number')
                    ->label('Passport Number')
                    ->maxLength(30)
                    ->required()
                    ->unique(
                        table: 'users',
                        column: 'passport_number',
                        ignorable: fn($record) => $record?->user
                    ),

                DatePicker::make('passport_expiry')
                    ->label('Passport Expiry Date'),

              

                TextInput::make('roll_number')
                 ->label(fn($get) => $get('institute') === 'college'
                        ? 'Enrolment Number'
                        : 'Roll Number')
                    
                    ->live()
                    ->maxLength(255),

                DatePicker::make('date_of_birth')
                    ->required(),

                Select::make('gender')
                    ->required()
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),

                TextInput::make('blood_group')
                    ->maxLength(10),

                TextInput::make('parent_name')
                    ->label('Parents Name')
                    ->maxLength(255),

                TextInput::make('parent_mobile')
                    ->label('Parents Mobile Number')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('city')
                    ->required(),

                TextInput::make('state'),

                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->disk('public')
                    ->directory('student-images')
                    ->visibility('public'),

                // Only for College
                Select::make('department')
                    ->label('Department')
                    ->options(function () {
                        return \App\Models\SchoolClass::where('institute', 'college')
                            ->whereNotNull('department')
                            ->pluck('department', 'department')
                            ->unique()
                            ->toArray();
                    })
                    ->live()
                    ->required(fn ($get) => $get('institute') === 'college')
                    ->hidden(fn ($get) => $get('institute') === 'school'),

                Select::make('program')
                    ->label('Program')
                    ->options(function ($get) {
                        if (! $get('department')) {
                            return [];
                        }
                        return \App\Models\SchoolClass::where('institute', 'college')
                            ->where('department', $get('department'))
                            ->whereNotNull('program')
                            ->pluck('program', 'program')
                            ->unique()
                            ->toArray();
                    })
                    ->live()
                    ->required(fn ($get) => $get('institute') === 'college')
                    ->hidden(fn ($get) => $get('institute') === 'school'),

                Select::make('semester')
                    ->label('Semester')
                    ->options(function ($get) {
                        if (! $get('program')) {
                            return [];
                        }
                        return \App\Models\SchoolClass::where('institute', 'college')
                            ->where('department', $get('department'))
                            ->where('program', $get('program'))
                            ->whereNotNull('semester')
                            ->pluck('semester', 'semester')
                            ->unique()
                            ->toArray();
                    })
                    ->required(fn ($get) => $get('institute') === 'college')
                    ->hidden(fn ($get) => $get('institute') === 'school'),

                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}