<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Filament\Support\FileUploadLimits;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\Rule;
class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Section::make('Institute Details')
                    ->description('Select the school or college and specific class/program.')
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
                            ->default(function () {
                                $user = auth()->user();
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    return 'school';
                                }
                                if ($user->coordinatedSchools()->exists()) {
                                    $hasSchools = $user->coordinatedSchools()->where('institute', 'school')->exists();
                                    $hasColleges = $user->coordinatedSchools()->where('institute', 'college')->exists();
                                    if ($hasColleges && !$hasSchools) {
                                        return 'college';
                                    }
                                    return 'school';
                                }
                                return $user->school?->institute ?? 'school';
                            })
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('school_id', null);
                                $set('class_id', null);
                                $set('section', null);
                                $set('department', null);
                                $set('program', null);
                                $set('semester', null);
                            }),

                        Select::make('school_id')
                            ->label(fn(Get $get) => $get('institute') === 'college'
                                ? 'College'
                                : 'School')
                            ->prefixIcon('heroicon-o-building-library')
                            ->options(function (Get $get) use ($user) {

                                $query = School::query()
                                    ->whereNotNull('name');

                                if ($get('institute')) {
                                    $query->where('institute', $get('institute'));
                                }

                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    // No restriction
                                } elseif ($user->coordinatedSchools()->exists()) {
                                    $query->where('national_coordinator_id', $user->id);
                                } else {
                                    $query->where('id', $user->school_id);
                                }

                                return $query->pluck('name', 'id')->toArray();
                            })
                            ->default(function () {
                                $user = auth()->user();
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    return null;
                                }
                                if ($user->coordinatedSchools()->count() === 1) {
                                    return $user->coordinatedSchools()->first()->id;
                                }
                                return $user->school_id;
                            })
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('class_id', null);
                                $set('section', null);
                                $set('department', null);
                                $set('program', null);
                                $set('semester', null);
                            }),

                        // Only for School
                        Select::make('class_group')
                            ->label('Class')
                            ->prefixIcon('heroicon-o-book-open')
                            ->options(function (Get $get) {
                                return \App\Models\SchoolClass::where('institute', 'school')
                                    ->where('school_id', $get('school_id'))
                                    ->select('name', 'academic_year')
                                    ->distinct()
                                    ->get()
                                    ->mapWithKeys(function ($class) {
                                        $key = $class->name . '|' . $class->academic_year;
                                        return [
                                            $key => "{$class->name} - AY {$class->academic_year}",
                                        ];
                                    })
                                    ->toArray();
                            })
                            ->live()
                            ->extraInputAttributes(['required' => false])
                            ->afterStateUpdated(fn(Set $set) => $set('section', null))
                            ->afterStateHydrated(function (Select $component, ?\Illuminate\Database\Eloquent\Model $record) {
                                if ($record && $record->class_id) {
                                    $schoolClass = \App\Models\SchoolClass::find($record->class_id);
                                    if ($schoolClass) {
                                        $component->state($schoolClass->name . '|' . $schoolClass->academic_year);
                                    }
                                }
                            })
                            ->required(fn(Get $get) => $get('institute') === 'school')
                            ->hidden(fn(Get $get) => $get('institute') === 'college')
                            ->searchable()
                            ->preload(),

                        Select::make('section')
                            ->label('Section')
                            ->prefixIcon('heroicon-o-rectangle-group')
                            ->extraInputAttributes(['required' => false])
                            ->options(function (Get $get) {
                                if (blank($get('class_group'))) {
                                    return [];
                                }

                                $parts = explode('|', $get('class_group'));
                                if (count($parts) !== 2)
                                    return [];

                                return \App\Models\SchoolClass::where('institute', 'school')
                                    ->where('school_id', $get('school_id'))
                                    ->where('name', $parts[0])
                                    ->where('academic_year', $parts[1])
                                    ->whereNotNull('section')
                                    ->pluck('section', 'section')
                                    ->toArray();
                            })
                            ->required(
                                fn(Get $get) =>
                                $get('institute') === 'school'
                            )
                            ->hidden(
                                fn(Get $get) =>
                                $get('institute') === 'college' || blank($get('class_group'))
                            )
                            ->searchable()
                            ->preload()
                            ->live(),

                        // Only for College
                        Select::make('program')
                            ->label('Program')
                            ->prefixIcon('heroicon-o-academic-cap')
                            ->extraInputAttributes(['required' => false])
                            ->options(function (Get $get) {
                                return \App\Models\SchoolClass::where('institute', 'college')
                                    ->where('school_id', $get('school_id'))
                                    ->whereNotNull('program')
                                    ->pluck('program', 'program')
                                    ->unique()
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('department', null);
                                $set('semester', null);
                            })
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->hidden(fn(Get $get) => $get('institute') === 'school'),

                        Select::make('department')
                            ->label('Department')
                            ->prefixIcon('heroicon-o-briefcase')
                            ->options(function (Get $get) {
                                if (!$get('program')) {
                                    return [];
                                }
                                return \App\Models\SchoolClass::where('institute', 'college')
                                    ->where('school_id', $get('school_id'))
                                    ->where('program', $get('program'))
                                    ->whereNotNull('department')
                                    ->pluck('department', 'department')
                                    ->unique()
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(fn(Set $set) => $set('semester', null))
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->extraInputAttributes(['required' => false])
                            ->hidden(fn(Get $get) => $get('institute') === 'school'),

                        Select::make('semester')
                            ->label('Semester')
                            ->prefixIcon('heroicon-o-clock')
                            ->extraInputAttributes(['required' => false])
                            ->options(function (Get $get) {
                                if (!$get('program') || !$get('department')) {
                                    return [];
                                }
                                return \App\Models\SchoolClass::where('institute', 'college')
                                    ->where('school_id', $get('school_id'))
                                    ->where('program', $get('program'))
                                    ->where('department', $get('department'))
                                    ->whereNotNull('semester')
                                    ->pluck('semester', 'semester')
                                    ->unique()
                                    ->toArray();
                            })
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->hidden(fn(Get $get) => $get('institute') === 'school'),
                    ]),

                Section::make('Personal Details')
                    ->description('Provide the core identity details of the student.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->prefixIcon('heroicon-o-user')
                            ->required()
                            ->extraInputAttributes(['required' => false]),

                        TextInput::make('email')
                            ->prefixIcon('heroicon-o-envelope')
                            ->email()
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->unique(
                                table: 'users',
                                column: 'email',
                                ignorable: fn($record) => $record?->user
                            ),

                        TextInput::make('passport_number')
                            ->label('Passport Number')
                            ->prefixIcon('heroicon-o-identification')
                            ->maxLength(30)
                            ->minLength(6)
                            ->rule('regex:/^[A-Za-z0-9]{8}$/')
                            ->validationMessages([
                                'regex' => 'Passport Number must contain exactly 8 alphanumeric characters.',
                                'length' => 'Passport Number must contain exactly 8 alphanumeric characters.',
                            ])
                            ->unique(
                                table: 'users',
                                column: 'passport_number',
                                ignorable: fn($record) => $record?->user
                            )
                            ->dehydrateStateUsing(fn($state) => filled($state) ? strtoupper($state) : null)
                            ->placeholder('e.g. A1234567'),

                        DatePicker::make('passport_expiry')
                            ->label('Passport Expiry Date')
                            ->prefixIcon('heroicon-o-calendar')
                            ->minDate(now())
                            ->validationMessages([
                                'min_date' => 'Passport expiry date must be today or a future date.',
                            ]),

                        TextInput::make('roll_number')
                            ->label(fn(Get $get) => $get('institute') === 'college'
                                ? 'Enrollment Number'
                                : 'Roll Number')
                            ->prefixIcon('heroicon-o-hashtag')
                            ->live()
                            ->maxLength(255)
                            ->extraInputAttributes(['required' => false])
                            ->required()
                            ->rules([
                                fn(Get $get, $record) => Rule::unique('students', 'roll_number')
                                    ->where(function ($query) use ($get) {
                                        $classId = null;
                                        if ($get('institute') === 'school' && $get('class_group') && $get('section')) {
                                            $parts = explode('|', $get('class_group'));
                                            if (count($parts) === 2) {
                                                $cls = \App\Models\SchoolClass::where('institute', 'school')
                                                    ->where('school_id', $get('school_id'))
                                                    ->where('name', $parts[0])
                                                    ->where('academic_year', $parts[1])
                                                    ->where('section', $get('section'))
                                                    ->first();
                                                $classId = $cls?->id;
                                            }
                                        }
                                        return $query
                                            ->where('school_id', $get('school_id'))
                                            ->where('class_id', $classId)
                                            ->where('section', $get('section'));
                                    })
                                    ->ignore($record?->id),
                            ])
                            ->rule('regex:/^[A-Za-z0-9\/]+$/')
                            ->validationMessages([
                                'regex' => 'PLEASE ENTER A VALID ROLL NUMBER.',
                                'unique' => 'This roll number already exists for the selected class and section.',
                            ])
                            ->validationAttribute(
                                fn(Get $get) => $get('institute') === 'college'
                                ? 'Enrollment Number'
                                : 'Roll Number'
                            ),

                        DatePicker::make('date_of_birth')
                            ->prefixIcon('heroicon-o-calendar')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->rule(fn() => 'after_or_equal:' . now()->subYears(120)->toDateString())
                            ->rule(fn() => 'before_or_equal:' . today()->toDateString())
                            ->validationMessages([
                                'after_or_equal' => 'Please enter a valid date of birth.',
                                'before_or_equal' => 'Date of birth cannot be in the future.',
                            ]),

                        Select::make('gender')
                            ->prefixIcon('heroicon-o-users')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ]),

                        Select::make('blood_group')
                            ->label('Blood Group')
                            ->prefixIcon('heroicon-o-heart')
                            ->options([
                                'A+' => 'A+',
                                'A-' => 'A-',
                                'B+' => 'B+',
                                'B-' => 'B-',
                                'AB+' => 'AB+',
                                'AB-' => 'AB-',
                                'O+' => 'O+',
                                'O-' => 'O-',
                            ])
                            ->searchable()
                            ->placeholder('Select Blood Group'),
                    ]),

                Section::make('Contact & Family')
                    ->description('Contact numbers and parent information.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('mobile_number')
                            ->label('Mobile Number')
                            ->prefixIcon('heroicon-o-phone')
                            ->live()
                            ->afterStateUpdated(
                                fn($state, $set) =>
                                $set('mobile_number', preg_replace('/[^0-9]/', '', $state))
                            )
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/')
                            ->unique(ignoreRecord: true),

                        TextInput::make('alternative_mobile_number')
                            ->label('Alternative Mobile Number')
                            ->prefixIcon('heroicon-o-phone')
                            ->tel()
                            ->live()
                            ->afterStateUpdated(
                                fn($state, $set) =>
                                $set('alternative_mobile_number', preg_replace('/[^0-9]/', '', $state))
                            )
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/')
                            ->helperText('Enter a 10-digit phone number'),

                        TextInput::make('father_name')
                            ->label('Father Name')
                            ->prefixIcon('heroicon-o-user')
                            ->maxLength(255),

                        TextInput::make('father_contact_number')
                            ->label('Father Mobile Number')
                            ->prefixIcon('heroicon-o-phone')
                            ->tel()
                            ->live()
                            ->afterStateUpdated(
                                fn($state, $set) =>
                                $set('father_contact_number', preg_replace('/[^0-9]/', '', $state))
                            )
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/')
                            ->helperText('Enter a 10-digit phone number'),

                        TextInput::make('parent_name')
                            ->label('Mother Name')
                            ->prefixIcon('heroicon-o-user')
                            ->maxLength(255),

                        TextInput::make('parent_mobile')
                            ->label('Mother Mobile Number')
                            ->prefixIcon('heroicon-o-phone')
                            ->tel()
                            ->live()
                            ->afterStateUpdated(
                                fn($state, $set) =>
                                $set('parent_mobile', preg_replace('/[^0-9]/', '', $state))
                            )
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/')
                            ->helperText('Enter a 10-digit phone number'),

                        TextInput::make('city')
                            ->prefixIcon('heroicon-o-map-pin')
                            ->required()
                            ->extraInputAttributes(['required' => false]),

                        TextInput::make('state')
                            ->prefixIcon('heroicon-o-map'),
                    ]),

                Section::make('Media & Status')
                    ->description('Upload profile picture and manage active status.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->disk(config('image-upload.temp_disk'))
                            ->directory(config('image-upload.temp_directory'))
                            ->visibility('private')
                            ->uploadingMessage('Uploading image…')
                            ->maxSize(FileUploadLimits::IMAGE_KB)
                            ->helperText('Maximum file size: 2 MB')
                            ->validationMessages(FileUploadLimits::imageMessages()),

                        Toggle::make('is_active')->onColor('success')->offColor('danger')
                            ->default(true),
                    ]),
            ]);
    }
}
