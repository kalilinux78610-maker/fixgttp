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
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Select::make('institute')
                    ->label('Institute Type')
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
                        $set('school_ids', []);
                        $set('target_class', null);
                        $set('target_section', null);
                        $set('target_program', null);
                        $set('target_department', null);
                        $set('target_semester', null);
                    }),

                Select::make('school_ids')
                    ->label(fn (Get $get) => $get('institute') === 'college' ? 'Select Colleges' : 'Select Schools')
                    ->options(function (Get $get) {
                        $institute = $get('institute') ?: 'school';
                        $user = auth()->user();
                        $query = School::where('institute', $institute);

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
                            return [];
                        }
                        if ($user->coordinatedSchools()->count() === 1) {
                            return [$user->coordinatedSchools()->first()->id];
                        }
                        if ($user->school_id) {
                            return [$user->school_id];
                        }
                        return [];
                    })
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('target_class', null);
                        $set('target_section', null);
                        $set('target_program', null);
                        $set('target_department', null);
                        $set('target_semester', null);
                    }),

                TextInput::make('title')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->maxLength(255),

                Textarea::make('body')
                    ->required()
                    ->extraInputAttributes(['required' => false])
                    ->columnSpanFull(),

                Select::make('type')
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
                    ->options([
                        'all' => 'All',
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'coordinators' => 'Coordinators',
                    ])
                    ->default('all')
                    ->required()
                    ->extraInputAttributes(['required' => false]),

                // School Specific Fields
                Select::make('target_class')
                    ->label('Target Class')
                    ->options(function (Get $get) {
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'school');
                        if (!empty($schoolIds)) {
                            $query->whereIn('school_id', $schoolIds);
                        }
                        return $query->pluck('name', 'name')->unique()->toArray();
                    })
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('target_section', null))
                    ->visible(fn(Get $get) => $get('institute') === 'school'),

                Select::make('target_section')
                    ->label('Target Section')
                    ->options(function (Get $get) {
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'school')->whereNotNull('section');
                        if (!empty($schoolIds)) {
                            $query->whereIn('school_id', $schoolIds);
                        }
                        if ($get('target_class')) {
                            $query->where('name', $get('target_class'));
                        }
                        return $query->pluck('section', 'section')->unique()->toArray();
                    })
                    ->searchable()
                    ->visible(fn(Get $get) => $get('institute') === 'school'),

                // College Specific Fields
                Select::make('target_program')
                    ->label('Target Program')
                    ->options(function (Get $get) {
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('program');
                        if (!empty($schoolIds)) {
                            $query->whereIn('school_id', $schoolIds);
                        }
                        return $query->pluck('program', 'program')->unique()->toArray();
                    })
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('target_department', null);
                        $set('target_semester', null);
                    })
                    ->visible(fn(Get $get) => $get('institute') === 'college'),

                Select::make('target_department')
                    ->label('Target Department')
                    ->options(function (Get $get) {
                        if (!$get('target_program')) {
                            return [];
                        }
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('department');
                        if (!empty($schoolIds)) {
                            $query->whereIn('school_id', $schoolIds);
                        }
                        $query->where('program', $get('target_program'));
                        return $query->pluck('department', 'department')->unique()->toArray();
                    })
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('target_semester', null))
                    ->visible(fn(Get $get) => $get('institute') === 'college'),

                Select::make('target_semester')
                    ->label('Target Semester')
                    ->options(function (Get $get) {
                        if (!$get('target_program') || !$get('target_department')) {
                            return [];
                        }
                        $schoolIds = (array) $get('school_ids');
                        $query = \App\Models\SchoolClass::where('institute', 'college')->whereNotNull('semester');
                        if (!empty($schoolIds)) {
                            $query->whereIn('school_id', $schoolIds);
                        }
                        $query->where('program', $get('target_program'))
                            ->where('department', $get('target_department'));
                        return $query->pluck('semester', 'semester')->unique()->toArray();
                    })
                    ->searchable()
                    ->visible(fn(Get $get) => $get('institute') === 'college'),

                Toggle::make('send_push')
                    ->label('Send Push Notification')
                    ->default(false),

                DateTimePicker::make('publish_at')
                    ->label('Schedule Publish')
                    ->helperText('Leave empty for immediate publication'),

                DateTimePicker::make('expires_at')
                    ->label('Expiry Date'),

                Select::make('created_by')
                    ->relationship('createdBy', 'name')
                    ->default($user->id)
                    ->disabled()
                    ->dehydrated()
                    ->extraInputAttributes(['required' => false])
                    ->required(),
            ]);
    }
}