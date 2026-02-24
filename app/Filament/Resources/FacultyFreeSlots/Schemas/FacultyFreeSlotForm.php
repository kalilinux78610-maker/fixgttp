<?php

namespace App\Filament\Resources\FacultyFreeSlots\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class FacultyFreeSlotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('teacher_id')
                    ->relationship('teacher', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Select::make('timetable_period_id')
                    ->label('Period')
                    ->relationship('timetablePeriod', 'period_label')
                    ->searchable()
                    ->preload(),
                
                Select::make('day_of_week')
                    ->options([
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ])
                    ->required(),
                
                TimePicker::make('start_time')
                    ->required(),
                
                TimePicker::make('end_time')
                    ->required(),
                
                DatePicker::make('specific_date')
                    ->helperText('Format: YYYY-MM-DD (If one-off availability)'),
                
                Select::make('status')
                    ->options([
                        'available' => 'Available',
                        'assigned' => 'Assigned',
                        'expired' => 'Expired',
                    ])
                    ->default('available')
                    ->required(),
                
                Textarea::make('note')
                    ->columnSpanFull(),
            ]);
    }
}
