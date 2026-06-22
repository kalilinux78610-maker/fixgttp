<?php

namespace App\Filament\Resources\Notices\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();

        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Notice Details')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('institute')
                    ->label('Institute Type')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->options(function () {
                        $user = auth()->user();
                        // National Coordinator jene both hoy
                        if (
                            $user->hasRole(['Super Admin', 'Admin']) ||
                            (
                                $user->hasRole('National Coordinator') &&
                                $user->coordinatedSchools()->where('institute', 'school')->exists() &&
                                $user->coordinatedSchools()->where('institute', 'college')->exists()
                            )
                        ) {
                            return [
                                'school' => 'School',
                                'college' => 'College',
                                'both' => 'Both (School & College)', // ✅
                            ];
                        }
                        return [
                            'school' => 'School',
                            'college' => 'College',
                        ];
                    })
                    ->default(function () {
                        $user = auth()->user();
                        if ($user->hasRole(['Super Admin', 'Admin']))
                            return 'school';
                        if ($user->coordinatedSchools()->exists()) {
                            $hasSchools = $user->coordinatedSchools()->where('institute', 'school')->exists();
                            $hasColleges = $user->coordinatedSchools()->where('institute', 'college')->exists();
                            if ($hasColleges && !$hasSchools)
                                return 'college';
                            return 'school';
                        }
                        return $user->school?->institute ?? 'school';
                    })
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('school_ids', []);
                        $set('college_ids', []);
                        $set('target_class', null);
                        $set('target_section', null);
                        $set('target_program', null);
                        $set('target_department', null);
                        $set('target_semester', null);
                    }),

                Select::make('school_ids')
                    ->label('Select Schools')
                    ->prefixIcon('heroicon-o-building-office')
                    ->options(function () {
                        $user = auth()->user();
                        $query = School::where('institute', 'school');
                        if (!$user->hasRole(['Super Admin', 'Admin'])) {
                            if ($user->coordinatedSchools()->exists()) {
                                $query->where('national_coordinator_id', $user->id);
                            } else {
                                $query->where('id', $user->school_id);
                            }
                        }
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->default(function () {
                        $user = auth()->user();
                        if ($user->hasRole(['Super Admin', 'Admin']))
                            return [];
                        if ($user->coordinatedSchools()->count() === 1) {
                            return [$user->coordinatedSchools()->first()->id];
                        }
                        if ($user->school_id && $user->school?->institute === 'school') {
                            return [$user->school_id];
                        }
                        return [];
                    })
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->visible(fn(Get $get) => in_array($get('institute'), ['school', 'both'])) // ✅
                    ->required(fn(Get $get) => in_array($get('institute'), ['school', 'both']))
                    ->extraInputAttributes(['required' => false])
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('target_class', null);
                        $set('target_section', null);
                    }),

                Select::make('college_ids')
                    ->label('Select Colleges')
                    ->prefixIcon('heroicon-o-building-library')
                    ->options(function () {
                        $user = auth()->user();
                        $query = School::where('institute', 'college');
                        if (!$user->hasRole(['Super Admin', 'Admin'])) {
                            if ($user->coordinatedSchools()->exists()) {
                                $query->where('national_coordinator_id', $user->id);
                            } else {
                                $query->where('id', $user->school_id);
                            }
                        }
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->default(function () {
                        $user = auth()->user();
                        if ($user->hasRole(['Super Admin', 'Admin']))
                            return [];
                        if ($user->school_id && $user->school?->institute === 'college') {
                            return [$user->school_id];
                        }
                        return [];
                    })
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->visible(fn(Get $get) => in_array($get('institute'), ['college', 'both'])) // ✅
                    ->required(fn(Get $get) => in_array($get('institute'), ['college', 'both']))
                    ->extraInputAttributes(['required' => false])
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('target_program', null);
                        $set('target_department', null);
                        $set('target_semester', null);
                    }),

                TextInput::make('title')
                    ->prefixIcon('heroicon-o-document-text')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->maxLength(255),

                Textarea::make('body')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->columnSpanFull(),

                Select::make('type')
                    ->prefixIcon('heroicon-o-tag')
                    ->options([
                        'news' => 'News',
                        'event' => 'Event',
                        'announcement' => 'Announcement',
                        'alert' => 'Alert',
                    ])
                    ->default('announcement')
                    ->required()
                    ->extraInputAttributes(['required' => false]),

                Select::make('target_audience')
                    ->prefixIcon('heroicon-o-users')
                    ->options([
                        'all' => 'All',
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'coordinators' => 'Coordinators',
                    ])
                    ->default('all')
                    ->required()
                    ->extraInputAttributes(['required' => false]),

                // School fields — school ya both ma show
                Select::make('target_class')
                    ->label('Target Class')
                    ->prefixIcon('heroicon-o-book-open')
                    ->options(function (Get $get) {
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'school');
                        if (!empty($schoolIds))
                            $query->whereIn('school_id', $schoolIds);
                        return $query->pluck('name', 'name')->unique()->toArray();
                    })
                    ->searchable()
                    ->multiple()
                    ->live()
                    ->afterStateUpdated(fn(Set $set) => $set('target_section', null))
                    ->visible(fn(Get $get) => in_array($get('institute'), ['school', 'both'])), // ✅

                Select::make('target_section')
                    ->label('Target Section')
                    ->prefixIcon('heroicon-o-rectangle-group')
                    ->options(function (Get $get) {
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'school')->whereNotNull('section');
                        if (!empty($schoolIds))
                            $query->whereIn('school_id', $schoolIds);
                        $targetClass = (array) $get('target_class');
                        if (!empty($targetClass))
                            $query->whereIn('name', $targetClass);
                        return $query->pluck('section', 'section')->unique()->toArray();
                    })
                    ->searchable()
                    ->multiple()
                    ->visible(fn(Get $get) => in_array($get('institute'), ['school', 'both'])), // ✅

                Select::make('target_program')
                    ->label('Target Program')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->options(function (Get $get) {
                        $collegeIds = (array) $get('college_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('program');
                        if (!empty($collegeIds))
                            $query->whereIn('school_id', $collegeIds);
                        return $query->pluck('program', 'program')->unique()->toArray();
                    })
                    ->searchable()
                    ->multiple()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('target_department', null);
                        $set('target_semester', null);
                    })
                    ->visible(fn(Get $get) => in_array($get('institute'), ['college', 'both'])), // ✅

                Select::make('target_department')
                    ->label('Target Department')
                    ->prefixIcon('heroicon-o-briefcase')
                    ->options(function (Get $get) {
                        if (!$get('target_program'))
                            return [];
                        $collegeIds = (array) $get('college_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('department');
                        if (!empty($collegeIds))
                            $query->whereIn('school_id', $collegeIds);
                        $targetProgram = (array) $get('target_program');
                        if (!empty($targetProgram))
                            $query->whereIn('program', $targetProgram);
                        return $query->pluck('department', 'department')->unique()->toArray();
                    })
                    ->searchable()
                    ->multiple()
                    ->live()
                    ->afterStateUpdated(fn(Set $set) => $set('target_semester', null))
                    ->visible(fn(Get $get) => in_array($get('institute'), ['college', 'both'])), // ✅

                Select::make('target_semester')
                    ->label('Target Semester')
                    ->prefixIcon('heroicon-o-clock')
                    ->options(function (Get $get) {
                        if (!$get('target_program') || !$get('target_department'))
                            return [];
                        $collegeIds = (array) $get('college_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('semester');
                        if (!empty($collegeIds))
                            $query->whereIn('school_id', $collegeIds);
                        $targetProgram = (array) $get('target_program');
                        if (!empty($targetProgram))
                            $query->whereIn('program', $targetProgram);
                        $targetDepartment = (array) $get('target_department');
                        if (!empty($targetDepartment))
                            $query->whereIn('department', $targetDepartment);
                        return $query->pluck('semester', 'semester')->unique()->toArray();
                    })
                    ->searchable()
                    ->multiple()
                    ->visible(fn(Get $get) => in_array($get('institute'), ['college', 'both'])), // ✅




                DateTimePicker::make('publish_at')
                    ->label('Schedule Publish')
                    ->prefixIcon('heroicon-o-calendar')
                    ->helperText('Leave empty for immediate publication')
                    ->native(false)
                    ->default(now())
                    ->minDate(now())
                    ->displayFormat('d/m/Y H:i')
                    ->seconds(false)
                    ->required(),

                DateTimePicker::make('expires_at')
                    ->label('Expiry Date')
                    ->prefixIcon('heroicon-o-calendar')
                    ->native(false)
                    ->minDate(now())
                    ->displayFormat('d/m/Y H:i')
                    ->seconds(false)
                    ->after('publish_at')
                    ->required(),

                Select::make('created_by')
                    ->prefixIcon('heroicon-o-user')
                    ->relationship('createdBy', 'name')
                    ->default($user->id)
                    ->disabled()
                    ->dehydrated()
                    ->extraInputAttributes(['required' => false])
                    ->required(),
                Toggle::make('send_push')
                    ->label('Send Push Notification')
                    ->default(false),
                    ])
            ]);
    }
}
