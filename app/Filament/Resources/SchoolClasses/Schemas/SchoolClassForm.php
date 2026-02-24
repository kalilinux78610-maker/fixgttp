<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use App\Models\School;

class SchoolClassForm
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

                TextInput::make('name')
                    ->label('Class Name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Grade 10'),

                TextInput::make('section')
                    ->label('Section')
                    ->maxLength(255)
                    ->placeholder('e.g. A'),

                TextInput::make('academic_year')
                    ->label('Academic Year')
                    ->required()
                    ->maxLength(20)
                    ->placeholder('e.g. 2025-2026'),

                TextInput::make('capacity')
                    ->label('Class Capacity')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->placeholder('e.g. 40'),
            ]);
    }
}