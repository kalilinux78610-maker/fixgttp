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
                    ->default('school')
                    ->required()
                    ->live(),

                Select::make('school_ids')
                    ->label('Select Schools')
                    ->options(fn() => School::where('institute', 'school')->pluck('name', 'id'))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible(fn($get) => $get('institute') === 'school'),

                Select::make('school_ids')
                    ->label('Select Colleges')
                    ->options(fn() => School::where('institute', 'college')->pluck('name', 'id'))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible(fn($get) => $get('institute') === 'college'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('body')
                    ->required()
                    ->columnSpanFull(),

                Select::make('type')
                    ->options([
                        'news' => 'News',
                        'event' => 'Event',
                        'announcement' => 'Announcement',
                        'alert' => 'Alert',
                    ])
                    ->default('announcement')
                    ->required(),

                Select::make('target_audience')
                    ->options([
                        'all' => 'All',
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'coordinators' => 'Coordinators',
                    ])
                    ->default('all')
                    ->required(),

                // School Specific Fields
                Select::make('target_class')
                    ->label('Target Class')
                    ->options(\App\Models\SchoolClass::where('institute', 'school')->pluck('name', 'name')->unique())
                    ->searchable()
                    ->visible(fn($get) => $get('institute') === 'school'),

                Select::make('target_section')
                    ->label('Target Section')
                    ->options(\App\Models\SchoolClass::where('institute', 'school')->whereNotNull('section')->pluck('section', 'section')->unique())
                    ->searchable()
                    ->visible(fn($get) => $get('institute') === 'school'),

                // College Specific Fields
                Select::make('target_program')
                    ->label('Target Program')
                    ->options(\App\Models\SchoolClass::where('institute', 'college')->whereNotNull('program')->pluck('program', 'program')->unique())
                    ->searchable()
                    ->visible(fn($get) => $get('institute') === 'college'),

                Select::make('target_department')
                    ->label('Target Department')
                    ->options(\App\Models\SchoolClass::where('institute', 'college')->whereNotNull('department')->pluck('department', 'department')->unique())
                    ->searchable()
                    ->visible(fn($get) => $get('institute') === 'college'),

                Select::make('target_semester')
                    ->label('Target Semester')
                    ->options(\App\Models\SchoolClass::where('institute', 'college')->whereNotNull('semester')->pluck('semester', 'semester')->unique())
                    ->searchable()
                    ->visible(fn($get) => $get('institute') === 'college'),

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
                    ->required(),
            ]);
    }
}