<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;
use App\Models\Syllabus;
use Illuminate\Support\Carbon;

class ScheduleForm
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
                    ->preload()
                    ->reactive() 
                    ->afterStateUpdated(function (callable $set, $state) {
                        $set('faculty_id', null);
                        $set('syllabus_id', null);
                    }),

               Select::make('faculty_id')
                    ->label('Faculty')
                    ->searchable()
                    ->preload()
                    ->options(function (callable $get) use ($user, $isSuperAdmin) {
                        $schoolId = $get('school_id');
                        if (!$schoolId) return [];

                        return $isSuperAdmin
                            ? User::role('Faculty')->where('school_id', $schoolId)->pluck('name', 'id')
                            : User::role('Faculty')->where('school_id', $schoolId)->pluck('name', 'id');
                    }),

               Select::make('syllabus_id')
                    ->label('Syllabus')
                    ->searchable()
                    ->preload()
                    ->options(function (callable $get) use ($user, $isSuperAdmin) {
                        $schoolId = $get('school_id');
                        if (!$schoolId) return [];

                        return $isSuperAdmin
                            ? Syllabus::where('school_id', $schoolId)->pluck('title', 'id')
                            : Syllabus::where('school_id', $schoolId)->pluck('title', 'id');
                    }),

                TextInput::make('class_name'),

                TextInput::make('subject'),

                Select::make('day_of_week')
                    ->options([
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ]),

              TimePicker::make('start_time')
                    ->label('Start Time')
                    ->required()
                    ->reactive(),

              TimePicker::make('end_time')
                    ->label('End Time')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($get('start_time') && $state < $get('start_time')) {
                            $set('end_time', $get('start_time'));
                        }
                    })
                    ->helperText('End Time cannot be before Start Time')
                    ->rules([
                        'required',
                        function ($attribute, $value, $fail) {
                            $startTime = request()->input('start_time');
                            if ($startTime && $value < $startTime) {
                                $fail('End Time cannot be before Start Time.');
                            }
                        },
                    ]),
                DatePicker::make('schedule_date')
                    ->label('Schedule Date')
                    ->required()
                    ->reactive()
                    ->helperText('Cannot select past date')
                    ->rules([
                        'after_or_equal:' . Carbon::now()->format('Y-m-d'),
                    ]),
                
                ]);
    }
}