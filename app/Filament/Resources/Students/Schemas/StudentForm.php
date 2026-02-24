<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->options(fn () => $isSuperAdmin
                        ? School::pluck('name', 'id')  
                        : School::where('id', $user->school_id)->pluck('name', 'id')),

                Select::make('user_id')
                    ->label('Student')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->options(fn () => $isSuperAdmin
                        ? User::role('Student')->pluck('name', 'id')  
                        : User::role('Student')->where('school_id', $user->school_id)->pluck('name', 'id')),

                Select::make('class_id')
                    ->relationship('schoolClass', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('admission_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('roll_number')
                    ->maxLength(255),

                DatePicker::make('date_of_birth'),

                Select::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),

                TextInput::make('blood_group')
                    ->maxLength(10),

                TextInput::make('parent_name')
                    ->maxLength(255),

                TextInput::make('parent_mobile')
                    ->tel()
                    ->maxLength(255),

               
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}