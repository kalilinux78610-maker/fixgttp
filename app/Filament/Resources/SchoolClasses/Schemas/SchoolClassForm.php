<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\Rule;

class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();

        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Class Details')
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
                    ->live()
                    ->afterStateUpdated(fn(Set $set) => $set('school_id', null))
                    ->searchable()
                    ->preload(),

                Select::make('school_id')
                    ->label(fn(Get $get) => $get('institute') === 'college'
                        ? 'College'
                        : 'School')
                    ->prefixIcon('heroicon-o-building-library')
                    ->options(function (Get $get) use ($user) {

                        $query = School::query();

                        if ($get('institute')) {
                            $query->where('institute', $get('institute'));
                        }

                        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                            // No restriction
                        } elseif ($user->coordinatedSchools()->exists()) {
                            $query->where('national_coordinator_id', $user->id);
                        } elseif ($user->school_id) {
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
                    ->live(),

                TextInput::make('name')
                    ->label('Class Name')
                    ->prefixIcon('heroicon-o-book-open')
                    ->required(fn(Get $get) => $get('institute') === 'school')
                    ->hidden(fn(Get $get) => $get('institute') === 'college')
                    ->extraInputAttributes(['required' => false])
                    ->maxLength(255)
                    ->placeholder('e.g. Grade 10')
                    ->rules([
                        fn(Get $get, $record) => Rule::unique((new \App\Models\SchoolClass())->getTable(), 'name')
                            ->where(function ($query) use ($get) {
                                return $query
                                    ->where('school_id', $get('school_id'))
                                    ->where('section', $get('section'))
                                    ->where('academic_year', $get('academic_year'));
                            })
                            ->ignore($record?->id),
                    ])
                    ->validationMessages([
                        'unique' => 'This class already exists for the selected school, section, and academic year.',
                    ]),

                TextInput::make('section')
                    ->label('Section')
                    ->prefixIcon('heroicon-o-rectangle-group')
                    ->required(fn(Get $get) => $get('institute') === 'school')
                    ->extraInputAttributes(['required' => false])
                    ->hidden(fn(Get $get) => $get('institute') === 'college')
                    ->maxLength(255)
                    ->placeholder('e.g. A')
                    ->rules(['regex:/^[^-]*$/'])
                    ->validationMessages([
                        'regex' => 'Section cannot contain negative values.',
                    ]),

                TextInput::make('program')
                    ->label('Program')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->extraInputAttributes(['required' => false])
                    ->hidden(fn(Get $get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. B.Tech ')
                    ->rules([
                        fn(Get $get, $record) => Rule::unique((new \App\Models\SchoolClass())->getTable(), 'program')
                            ->where(function ($query) use ($get) {
                                return $query
                                    ->where('school_id', $get('school_id'))
                                    ->where('department', $get('department'))
                                    ->where('semester', $get('semester'))
                                    ->where('academic_year', $get('academic_year'));
                            })
                            ->ignore($record?->id),
                    ])
                    ->validationMessages([
                        'unique' => 'This class already exists for the selected college, department, program, semester, and academic year.',
                    ]),

                TextInput::make('department')
                    ->label('Department')
                    ->prefixIcon('heroicon-o-building-office')
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->extraInputAttributes(['required' => false])
                    ->hidden(fn(Get $get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. Computer Science'),

                Select::make('semester')
                    ->label('Semester')
                    ->prefixIcon('heroicon-o-clock')
                    ->options([
                        '1' => 'Semester 1',
                        '2' => 'Semester 2',
                        '3' => 'Semester 3',
                        '4' => 'Semester 4',
                        '5' => 'Semester 5',
                        '6' => 'Semester 6',
                        '7' => 'Semester 7',
                        '8' => 'Semester 8',
                    ])
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->extraInputAttributes(['required' => false])
                    ->hidden(fn(Get $get) => $get('institute') === 'school'),

                TextInput::make('academic_year')
                    ->label('Academic Year')
                    ->prefixIcon('heroicon-o-calendar')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->maxLength(20)
                    ->placeholder('e.g. 2025-2026')
                    ->rule('regex:/^\d{4}-\d{4}$/')
                    ->validationMessages([
                        'regex' => 'Academic Year format must be like 2025-2026',
                    ]),
                ])
            ]);
    }
}
