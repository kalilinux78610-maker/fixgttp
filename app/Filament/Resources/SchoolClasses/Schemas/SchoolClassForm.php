<?php
 
namespace App\Filament\Resources\SchoolClasses\Schemas;
 
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
 
class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
 
        return $schema
            ->components([
 
                Select::make('institute')
                    ->label('Institute')
                    ->options([
                        'school' => 'School',
                        'college' => 'College',
                    ])
                    ->required()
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
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('school_id', null))
                    ->searchable()
                    ->preload(),
 
                Select::make('school_id')
                    ->label(fn(Get $get) => $get('institute') === 'college'
                        ? 'College'
                        : 'School')
                    ->options(function (Get $get) use ($user) {
 
                        $query = School::query();
 
                        if ($get('institute')) {
                            $query->where('institute', $get('institute'));
                        }
 
                        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                            // No restriction
                        } elseif ($user->coordinatedSchools()->exists()) {
                            $query->where('national_coordinator_id', $user->id);
                        } elseif ($user->school_id) {
                            $query->where('id', $user->school_id);
                        }
 
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->default(function () {
                        $user = auth()->user();
                        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                            return null;
                        }
                        if ($user->coordinatedSchools()->count() === 1) {
                            return $user->coordinatedSchools()->first()->id;
                        }
                        return $user->school_id;
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),
 
                TextInput::make('name')
                    ->label('Class Name')
                    ->required(fn(Get $get) => $get('institute') === 'school')
                    ->hidden(fn(Get $get) => $get('institute') === 'college')
                    ->maxLength(255)
                    ->placeholder('e.g. Grade 10'),
 
                TextInput::make('section')
                    ->label('Section')
                    ->hidden(fn(Get $get) => $get('institute') === 'college')
                    ->maxLength(255)
                    ->placeholder('e.g. A'),
 
                TextInput::make('program')
                    ->label('Program')
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->hidden(fn(Get $get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. BS Computer Science'),
 
                TextInput::make('department')
                    ->label('Department')
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->hidden(fn(Get $get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. Computer Science'),
 
                TextInput::make('semester')
                    ->label('Semester')
                    ->required(fn(Get $get) => $get('institute') === 'college')
                    ->hidden(fn(Get $get) => $get('institute') === 'school')
                    ->maxLength(255)
                    ->placeholder('e.g. First Semester'),
 
                TextInput::make('academic_year')
                    ->label('Academic Year')
                    ->required()
                    ->maxLength(20)
                    ->placeholder('e.g. 2025-2026'),
            ]);
    }
}