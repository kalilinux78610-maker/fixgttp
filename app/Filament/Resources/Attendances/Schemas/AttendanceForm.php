<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use App\Models\User;
use App\Models\School;
use Illuminate\Support\Facades\Auth;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('school_id')
                    ->label('School')
                    ->options(School::pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) {
                            $set('attendance_list', []);
                            return;
                        }

                        $faculty = User::role('Faculty')
                            ->where('school_id', $state)
                            ->get();

                        $attendanceList = $faculty->map(function ($user) {
                            return [
                                'user_id' => $user->id,
                                'user_name' => $user->name,
                                'status' => 'present',
                                'is_selected' => false,
                            ];
                        })->toArray();

                        $set('attendance_list', $attendanceList);
                    }),

                Select::make('user_id')
                    ->label('Faculty Member')
                    ->options(fn ($get) => User::role('Faculty')
                        ->where('school_id', $get('school_id'))
                        ->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->hidden(fn ($get) => !empty($get('attendance_list')))
                    ->required(fn ($get) => empty($get('attendance_list'))),

                DatePicker::make('date')
                    ->required()
                    ->default(now()),

                Repeater::make('attendance_list')
                    ->label('Faculty Attendance List')
                    ->schema([
                        Checkbox::make('is_selected')
                            ->label('Mark?')
                            ->required()
                            ->default(false),
                        Hidden::make('user_id'),
                        TextInput::make('user_name')
                            ->label('Faculty Name')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('status')
                            ->options([
                                'present' => 'Present',
                                'absent' => 'Absent',
                                'late' => 'Late',
                                'half_day' => 'Half Day',
                            ])
                            ->default('present')
                            ->required(),
                      
                        Textarea::make('remarks')
                            ->rows(1),
                    ])
                    ->columns(7)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->visible(fn ($get) => !empty($get('attendance_list')))
                    ->columnSpanFull(),

                Select::make('status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                        'half_day' => 'Half Day',
                    ])
                    ->visible(fn ($get) => empty($get('attendance_list')))
                    ->required(fn ($get) => empty($get('attendance_list'))),

                // TimePicker::make('check_in')
                //     ->visible(fn ($get) => empty($get('attendance_list')))
                //     ->seconds(false),

                // TimePicker::make('check_out')
                //     ->visible(fn ($get) => empty($get('attendance_list')))
                //     ->seconds(false),

                Textarea::make('remarks')
                    ->visible(fn ($get) => empty($get('attendance_list')))
                    ->maxLength(65535),

            ]);
    }
}