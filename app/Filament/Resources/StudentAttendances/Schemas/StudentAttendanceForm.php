<?php

namespace App\Filament\Resources\StudentAttendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;

class StudentAttendanceForm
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
                    ->preload()
                    ->reactive() 
                    ->afterStateUpdated(function (callable $set, $state) {
                        $set('student_id', null);
                        $set('class_id', null);
                        $set('subject_id', null);
                        $set('teacher_id', null);
                    }),

               
               Select::make('student_id')
                    ->label('Student')
                    ->options(fn ($get) => $get('school_id')
                        ? ($isSuperAdmin
                            ? \App\Models\Student::where('school_id', $get('school_id'))
                                ->with('user') 
                                ->get()
                                ->pluck('user.name', 'id') 
                            : \App\Models\Student::where('school_id', $get('school_id'))
                                ->with('user')
                                ->get()
                                ->pluck('user.name', 'id'))
                        : [])
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive(),

                Select::make('class_id')
                    ->label('Class')
                    ->options(fn ($get) => $get('school_id')
                        ? ($isSuperAdmin
                            ? SchoolClass::where('school_id', $get('school_id'))->pluck('name','id')
                            : SchoolClass::where('school_id', $get('school_id'))->pluck('name','id'))
                        : [])
                    ->required()
                    ->searchable()
                    ->preload(),


              Select::make('subject_id')
                    ->label('Subject')
                    ->options(fn ($get) => $get('school_id')
                        ? ($isSuperAdmin
                            ? Subject::where('school_id', $get('school_id'))->pluck('name','id')
                            : Subject::where('school_id', $get('school_id'))->pluck('name','id'))
                        : [])
                    ->searchable()
                    ->preload(),
   

                DatePicker::make('date')
                    ->label('Date')
                    ->default(now())
                    ->required()
                    ->reactive()
                    ->helperText('Cannot select past date')
                    ->rules([
                        'required',
                        'after_or_equal:' . now()->format('Y-m-d'), 
                    ]),
                Select::make('status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                        'half_day' => 'Half Day',
                    ])
                    ->required(),

                Textarea::make('remarks')
                    ->columnSpanFull(),

               Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(fn ($get) => $get('school_id')
                        ? ($isSuperAdmin
                            ? User::role('Faculty')->where('school_id', $get('school_id'))->pluck('name','id')
                            : User::role('Faculty')->where('school_id', $get('school_id'))->pluck('name','id'))
                        : [])
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }
}