<?php

namespace App\Filament\Resources\TimetableItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;

class TimetableItemForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([

                Select::make('school_id')
                    ->label('School')
                    ->options(fn () => $isSuperAdmin
                        ? School::pluck('name', 'id')
                        : School::where('id', $user->school_id)->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

              Select::make('class_id')
                ->label('Class / Section')
                ->options(function () use ($user, $isSuperAdmin) {
                    $query = $isSuperAdmin
                        ? \App\Models\SchoolClass::query()
                        : \App\Models\SchoolClass::where('school_id', $user->school_id);

                    return $query->get()->mapWithKeys(fn($class) => [
                        $class->id => $class->name . ' - ' . $class->section
                    ]);
                })
                ->required()
                ->searchable()
                ->preload(),

                Select::make('subject_id')
                    ->relationship('subject', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

               Select::make('teacher_id')
                    ->label('Faculty')
                    ->options(fn (callable $get) => $isSuperAdmin
                        ? User::role('Faculty')
                            ->when($get('school_id'), fn($query, $schoolId) => $query->where('school_id', $schoolId))
                            ->pluck('name', 'id')
                        : User::role('Faculty')->where('school_id', $user->school_id)->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive(),
              
                Select::make('day_of_week')
                    ->label('Day ')
                    ->options([
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                        7 => 'Sunday',
                    ])
                    ->required(),

                TimePicker::make('start_time')
                    ->required()
                    ->seconds(false),

                TimePicker::make('end_time')
                    ->required()
                    ->seconds(false)
                    ->after('start_time'),

                // Toggle::make('is_volunteer_available')
                //     ->label('Available for Volunteer Work')
                //     ->default(false),

            ]);
    }
}