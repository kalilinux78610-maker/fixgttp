<?php

namespace App\Filament\Resources\Faculties\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Filament\Support\FileUploadLimits;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;

class FacultyForm
{
    public static function configure(Schema $schema): Schema
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Section::make('Institute Profile')
                    ->description('Assign the faculty to an institute and class/program.')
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
                                /** @var \App\Models\User $user */
                                $user = Auth::user();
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
                                $set('class_id', []);
                                $set('section', []);
                                $set('department', []);
                                $set('program', []);
                                $set('semester', []);
                            }),

                        Select::make('school_id')
                            ->label(fn(Get $get) => $get('institute') === 'college'
                                ? 'College'
                                : 'School')
                            ->prefixIcon('heroicon-o-building-library')
                            ->options(function (Get $get) use ($user) {
                                $query = School::query()->whereNotNull('name');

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
                                /** @var \App\Models\User $user */
                                $user = Auth::user();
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
                                $set('class_id', []);
                                $set('section', []);
                                $set('department', []);
                                $set('program', []);
                                $set('semester', []);
                            }),

                        Repeater::make('class_assignments')
                            ->label('Class Assignments')
                            ->schema([
                                Select::make('class_group')
                                    ->label('Class')
                                    ->options(function (Get $get) {
                                        // Since we are in a repeater, the parent form holds school_id.
                                        // We need to go up one level to get the school_id.
                                        // Repeater items don't have their own school_id.
                                        // Filament's Get $get usually refers to the repeater item data,
                                        // so we use $get('../../school_id') to access the parent's school_id.
                                        $schoolId = $get('../../school_id');
                                        if (!$schoolId) return [];

                                        return \App\Models\SchoolClass::where('institute', 'school')
                                            ->where('school_id', $schoolId)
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
                                    ->afterStateUpdated(fn(Set $set) => $set('section', null))
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                             Select::make('section')
                            ->label('Section')
                            ->options(function (Get $get) {
                                if (blank($get('class_group'))) {
                                    return [];
                                }

                                $schoolId = $get('../../school_id');
                                $parts = explode('|', $get('class_group'));
                                if (count($parts) !== 2) return [];

                                $allAssignments = $get('../../class_assignments') ?? [];
                                $currentGroup = $get('class_group');
                                $currentSection = $get('section');

                                $usedSectionsInForm = collect($allAssignments)
                                    ->filter(fn($item) =>
                                        ($item['class_group'] ?? null) === $currentGroup &&
                                        !blank($item['section'] ?? null) &&
                                        ($item['section'] ?? null) !== $currentSection
                                    )
                                    ->pluck('section')
                                    ->toArray();

                                $currentFacultyId = $get('../../id'); 

                                $assignedSectionsInDB = collect(
                                    \App\Models\Faculty::where('school_id', $schoolId)
                                        ->when($currentFacultyId, fn($q) => $q->where('id', '!=', $currentFacultyId))
                                        ->whereNotNull('class_id')
                                        ->pluck('class_id')
                                )
                                ->flatMap(fn($classId) => is_string($classId) ? json_decode($classId, true) : $classId)
                                ->filter()
                                ->unique()
                                ->pipe(function ($ids) use ($parts) {
                                    if ($ids->isEmpty()) return collect();
                                    return \App\Models\SchoolClass::whereIn('id', $ids->toArray())
                                        ->where('name', $parts[0])
                                        ->where('academic_year', $parts[1])
                                        ->whereNotNull('section')
                                        ->pluck('section');
                                })
                                ->toArray();

                                $excludeSections = array_unique(array_merge($usedSectionsInForm, $assignedSectionsInDB));

                                return \App\Models\SchoolClass::where('institute', 'school')
                                    ->where('school_id', $schoolId)
                                    ->where('name', $parts[0])
                                    ->where('academic_year', $parts[1])
                                    ->whereNotNull('section')
                                    ->whereNotIn('section', $excludeSections)
                                    ->pluck('section', 'section')
                                    ->unique()
                                    ->toArray();
                            })
                            ->live()
                            ->required()
                            ->searchable()
                            ->preload(),
                            ])
                            ->addActionLabel('Add Class')
                            ->minItems(fn(Get $get) => $get('institute') === 'college' ? 0 : 1)
                            ->columns(2)
                            ->hidden(fn(Get $get) => $get('institute') === 'college')
                            ->dehydrateStateUsing(fn($state, Get $get) => $get('institute') === 'school' ? $state : null)
                            ->afterStateHydrated(function (Repeater $component, ?\Illuminate\Database\Eloquent\Model $record) {
                                if ($record && !empty($record->class_id)) {
                                    $ids = is_string($record->class_id) ? json_decode($record->class_id, true) : $record->class_id;
                                    if (is_array($ids)) {
                                        $classes = \App\Models\SchoolClass::whereIn('id', $ids)->get();
                                        $assignments = [];
                                        foreach ($classes as $class) {
                                            if ($class->section) {
                                                $assignments[] = [
                                                    'class_group' => $class->name . '|' . $class->academic_year,
                                                    'section' => $class->section,
                                                ];
                                            }
                                        }
                                        $component->state($assignments);
                                    }
                                }
                            }),

                        // Only for College
                        Select::make('program')
                            ->label('Program')
                            ->prefixIcon('heroicon-o-academic-cap')
                            ->multiple()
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
                                $set('department', []);
                                $set('semester', []);
                            })
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->extraInputAttributes(['required' => false])
                            ->hidden(fn(Get $get) => $get('institute') === 'school')
                            ->dehydrateStateUsing(fn($state, Get $get) => $get('institute') === 'college' ? $state : null),

                        Select::make('department')
                            ->label('Department')
                            ->prefixIcon('heroicon-o-briefcase')
                            ->multiple()
                            ->options(function (Get $get) {
                                if (!$get('program')) {
                                    return [];
                                }
                                return \App\Models\SchoolClass::where('institute', 'college')
                                    ->where('school_id', $get('school_id'))
                                    ->whereIn('program', (array) $get('program'))
                                    ->whereNotNull('department')
                                    ->pluck('department', 'department')
                                    ->unique()
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(fn(Set $set) => $set('semester', []))
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->extraInputAttributes(['required' => false])
                            ->hidden(fn(Get $get) => $get('institute') === 'school')
                            ->dehydrateStateUsing(fn($state, Get $get) => $get('institute') === 'college' ? $state : null),

                        Select::make('semester')
                            ->label('Semester')
                            ->prefixIcon('heroicon-o-clock')
                            ->multiple()
                            ->options(function (Get $get) {
                                if (!$get('program') || !$get('department')) {
                                    return [];
                                }
                                return \App\Models\SchoolClass::where('institute', 'college')
                                    ->where('school_id', $get('school_id'))
                                    ->whereIn('program', (array) $get('program'))
                                    ->whereIn('department', (array) $get('department'))
                                    ->whereNotNull('semester')
                                    ->pluck('semester', 'semester')
                                    ->unique()
                                    ->toArray();
                            })
                            ->required(fn(Get $get) => $get('institute') === 'college')
                            ->extraInputAttributes(['required' => false])
                            ->hidden(fn(Get $get) => $get('institute') === 'school')
                            ->dehydrateStateUsing(fn($state, Get $get) => $get('institute') === 'college' ? $state : null),
                    ]),

                Section::make('Personal Details')
                    ->description('Provide the faculty core identity information.')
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
                                ignorable: fn(?\App\Models\Faculty $record) => $record?->user
                            ),

                        TextInput::make('passport_number')
                            ->label('Passport Number')
                            ->prefixIcon('heroicon-o-identification')
                            ->maxLength(30)
                            ->minLength(6)
                            ->rules([
                                function ($attribute, $value, $fail) {
                                    if (str_starts_with($value, '-')) {
                                        $fail('Negative values are not allowed.');
                                    }
                                },
                                'regex:/^[A-Za-z0-9]{8}$/',
                            ])
                            ->validationMessages([
                                'regex' => 'Passport Number must contain exactly 8 alphanumeric characters.',
                            ])
                            ->unique(
                                table: 'users',
                                column: 'passport_number',
                                ignorable: fn(?\App\Models\Faculty $record) => $record?->user
                            )
                            ->dehydrateStateUsing(fn($state) => filled($state) ? strtoupper($state) : null)
                            ->placeholder('e.g. A1234567'),

                        DatePicker::make('passport_expiry')
                            ->prefixIcon('heroicon-o-calendar')
                            ->label('Passport Expiry Date'),

                        TextInput::make('roll_number')
                            ->label('Faculty Number')
                            ->prefixIcon('heroicon-o-hashtag')
                            ->numeric()
                            ->rules(['integer', 'min:0'])
                            ->unique(
                                table: 'faculties',
                                column: 'roll_number',
                                ignoreRecord: true
                            )
                            ->validationMessages([
                                'min' => 'Negative values are not allowed.',
                                'integer' => 'Faculty Number must be a valid number.',
                                'unique' => 'This faculty number already exists.',
                            ]),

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

                Section::make('Contact Details')
                    ->description('Provide the faculty contact information.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->prefixIcon('heroicon-o-map-pin')
                            ->maxLength(255),

                        TextInput::make('city')
                            ->prefixIcon('heroicon-o-map-pin')
                            ->required()
                            ->extraInputAttributes(['required' => false]),

                        TextInput::make('state')
                            ->prefixIcon('heroicon-o-map'),
                    ]),

                Section::make('Media & Status')
                    ->description('Upload profile picture and toggle active status.')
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
                            ->helperText('Maximum file size: 2 MB')
                            ->maxSize(FileUploadLimits::IMAGE_KB)
                            ->validationMessages(FileUploadLimits::imageMessages()),

                        Toggle::make('is_active')->onColor('success')->offColor('danger')
                            ->default(true),
                    ]),
            ]);
    }
}

