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

                Select::make('class_id')
                    ->relationship('schoolClass', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(table: 'users', column: 'email', ignorable: fn ($record) => $record?->user),
                TextInput::make('passport_number')
                    ->label('Passport Number')
                    ->maxLength(30)
    ->unique(table: 'users', column: 'passport_number', ignoreRecord: true),
                DatePicker::make('passport_expiry')
                    ->label('Passport Expiry Date'),


              
                TextInput::make('admission_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('roll_number')
                    ->maxLength(255),

                DatePicker::make('date_of_birth')
                        ->required(),

                Select::make('gender')
                    ->required()
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),

                TextInput::make('blood_group')
                    ->maxLength(10),

                TextInput::make('parent_name')
                    ->label('Father name')
                    ->maxLength(255),

                TextInput::make('parent_mobile')
                    ->label('Father Mobile Number ')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('city')
                ->required(),
                TextInput::make('state'),

                Toggle::make('is_active')
                    ->default(true),
                Toggle::make('is_alumni')
                    ->label('Alumni Status')
                    ->default(false),
            ]);
    }
}