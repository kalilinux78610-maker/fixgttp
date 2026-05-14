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

                Select::make('institute')
                    ->label('Institute')
                    ->options([
                        'school' => 'School',
                        'college' => 'College',
                    ])
                    ->required()
                    ->default('school')
                    ->live()
                    ->searchable()
                    ->preload(),

                Select::make('school_id')
                    ->label(fn($get) => $get('institute') === 'college'
                        ? 'College'
                        : 'School')
                    ->options(function ($get) use ($isSuperAdmin, $user) {

                        $query = School::query();

                        if ($get('institute')) {
                            $query->where('institute', $get('institute'));
                        }
                        if (!$isSuperAdmin) {
                            $query->where('id', $user->school_id);
                        }

                        return $query->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),

                TextInput::make('name')
                    ->label('Class Name')
                    ->required(fn($get) => $get('institute') === 'school')
                    ->hidden(fn($get) => $get('institute') === 'college')
                    ->maxLength(255)
                    ->placeholder('e.g. Grade 10'),

                TextInput::make('section')
                    ->label('Section')
                    ->hidden(fn($get) => $get('institute') === 'college')
                    ->maxLength(255)
                    ->placeholder('e.g. A'),

                TextInput::make('academic_year')
                    ->label('Academic Year')
                    ->required()
                    ->maxLength(20)
                    ->placeholder('e.g. 2025-2026'),


                TextInput::make('department')
                    ->label('Department')
                    ->required(fn($get) => $get('institute') === 'college')
                    ->hidden(fn($get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. Computer Science'),

                TextInput::make('semester')
                    ->label('Semester')
                    ->required(fn($get) => $get('institute') === 'college')
                    ->hidden(fn($get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. First Semester'),

                TextInput::make('program')
                    ->label('Program')
                    ->required(fn($get) => $get('institute') === 'college')
                    ->hidden(fn($get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. BS Computer Science'),
            ]);
    }
}