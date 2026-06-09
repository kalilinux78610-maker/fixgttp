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

class FacultyForm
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
                        $set('class_id', []);
                        $set('section', []);
                        $set('department', []);
                        $set('program', []);
                        $set('semester', []);
                    }),

                Select::make('class_group')
                    ->label('Class')
                    ->multiple()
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
                    ->afterStateUpdated(fn(Set $set) => $set('section', []))
                    ->afterStateHydrated(function (Select $component, ?\Illuminate\Database\Eloquent\Model $record) {
                        if ($record && !empty($record->class_id)) {
                            $ids = is_string($record->class_id) ? json_decode($record->class_id, true) : $record->class_id;
                            if (is_array($ids)) {
                                $classes = \App\Models\SchoolClass::whereIn('id', $ids)->get();
                                $groups = [];
                                foreach ($classes as $class) {
                                    $groups[] = $class->name . '|' . $class->academic_year;
                                }
                                $component->state(array_unique($groups));
                            }
                        }
                    })
                    ->hidden(fn(Get $get) => $get('institute') === 'college')
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('section')
                    ->label('Section')
                    ->required()
                    ->multiple()
                    ->options(function (Get $get) {
                        if (blank($get('class_group'))) {
                            return [];
                        }

                        $groups = (array) $get('class_group');
                        $query = \App\Models\SchoolClass::where('institute', 'school')
                            ->where('school_id', $get('school_id'))
                            ->whereNotNull('section');

                        $query->where(function ($q) use ($groups) {
                            foreach ($groups as $group) {
                                $parts = explode('|', $group);
                                if (count($parts) === 2) {
                                    $q->orWhere(function ($subq) use ($parts) {
                                        $subq->where('name', $parts[0])
                                            ->where('academic_year', $parts[1]);
                                    });
                                }
                            }
                        });

                        return $query->pluck('section', 'section')->unique()->toArray();
                    })
                    ->hidden(
                        fn(Get $get) =>
                        $get('institute') === 'college' || blank($get('class_group'))
                    )
                    ->searchable()
                    ->preload()
                    ->dehydrateStateUsing(fn($state, Get $get) => $get('institute') === 'school' ? $state : null),

                // Only for College
                Select::make('program')
                    ->label('Program')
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

                //    TextInput::make('academic_year')
                //             ->label('Academic Year')
                //             ->required()
                //             ->maxLength(20)
                //             ->placeholder('e.g. 2025-2026')
                //             ->rule('regex:/^\d{4}-\d{4}$/')
                //             ->validationMessages([
                //                 'regex' => 'Academic Year format must be like 2025-2026',
                //             ]),
                TextInput::make('name')
                    ->required()
                    ->extraInputAttributes(['required' => false]),

                TextInput::make('email')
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
                        ignorable: fn($record) => $record?->user
                    )
                    ->dehydrateStateUsing(fn($state) => filled($state) ? strtoupper($state) : null)
                    ->placeholder('e.g. A1234567'),

                DatePicker::make('passport_expiry')
                    ->label('Passport Expiry Date'),

                TextInput::make('roll_number')
                    ->label('Faculty Number')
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
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->rule(fn() => 'after_or_equal:' . now()->subYears(120)->toDateString())
                    ->rule(fn() => 'before_or_equal:' . today()->toDateString())
                    ->validationMessages([
                        'after_or_equal' => 'Please enter a valid date of birth.',
                        'before_or_equal' => 'Date of birth cannot be in the future.',
                    ]),


                Select::make('gender')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),

                Select::make('blood_group')
                    ->label('Blood Group')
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

                TextInput::make('address')
                    ->maxLength(255),

                TextInput::make('city')
                    ->required()
                    ->extraInputAttributes(['required' => false]),

                TextInput::make('state'),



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

                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
