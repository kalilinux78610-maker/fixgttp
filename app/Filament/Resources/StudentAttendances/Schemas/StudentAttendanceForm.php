<?php

namespace App\Filament\Resources\StudentAttendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentAttendance;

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
                        $set('attendance_list', []); 
                    }),

                Select::make('class_id')
                    ->label('Class')
                    ->options(fn ($get) => $get('school_id')
                        ? SchoolClass::where('school_id', $get('school_id'))->pluck('name', 'id')
                        : [])
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) {
                            $set('attendance_list', []);
                            return;
                        }

                        $students = Student::where('class_id', $state)
                            ->with('user')
                            ->get();

                        $attendanceList = $students->map(function ($student) {
                            return [
                                'student_id'   => $student->id,
                                'student_name' => $student->user?->name ?? 'Unknown Student',
                                'status'       => 'present',
                                'is_selected'  => false,
                            ];
                        })->toArray();

                        $set('attendance_list', $attendanceList);
                    }),

                Select::make('subject_id')
                    ->label('Subject')
                    ->options(fn ($get) => $get('school_id')
                        ? Subject::where('school_id', $get('school_id'))->pluck('name', 'id')
                        : [])
                    ->searchable()
                    ->preload()
                    ->rules([
                        fn ($get, $record) => function (string $attribute, $value, $fail) use ($get, $record) {
                            $classId = $get('class_id');
                            $studentId = $get('student_id');
                            $subjectId = $value;
                            $teacherId = $get('teacher_id');
                            $date = $get('date');

                            if (!$subjectId || !$teacherId || !$date) return;
                            if (!$classId && !$studentId) return;

                            $query = StudentAttendance::query()
                                ->where('subject_id', $subjectId)
                                ->where('teacher_id', $teacherId)
                                ->where('date', $date);

                            if ($classId) {
                                $query->where('class_id', $classId);
                            } else {
                                $query->where('student_id', $studentId);
                            }

                            if ($record) {
                                $query->where('id', '!=', $record->id);
                            }

                            if ($query->exists()) {
                                $fail('Already student attendance created for this selection.');
                            }
                        },
                    ]),

                Select::make('student_id')
                    ->label('Student')
                    ->options(fn ($get) => $get('school_id')
                        ? Student::where('school_id', $get('school_id'))
                            ->with('user')
                            ->get()
                            ->pluck('user.name', 'id')
                        : [])
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->hidden(fn ($get) => filled($get('class_id')))          
                    ->required(fn ($get) => !filled($get('class_id'))),

                DatePicker::make('date')
                    ->label('Date')
                    ->default(now())
                    ->required()
                    ->reactive()
                    ->helperText('Cannot select past date')
                    ->rules([
                        'required',
                        'after_or_equal:' . now()->format('Y-m-d'),
                        fn ($get, $record) => function (string $attribute, $value, $fail) use ($get, $record) {
                            $classId = $get('class_id');
                            $studentId = $get('student_id');
                            $subjectId = $get('subject_id');
                            $teacherId = $get('teacher_id');
                            $date = $value;

                            if (!$subjectId || !$teacherId || !$date) return;
                            if (!$classId && !$studentId) return;

                            $query = StudentAttendance::query()
                                ->where('subject_id', $subjectId)
                                ->where('teacher_id', $teacherId)
                                ->where('date', $date);

                            if ($classId) {
                                $query->where('class_id', $classId);
                            } else {
                                $query->where('student_id', $studentId);
                            }

                            if ($record) {
                                $query->where('id', '!=', $record->id);
                            }

                            if ($query->exists()) {
                                $fail('Already student attendance created for this selection.');
                            }
                        },
                    ]),

                Select::make('teacher_id')
                    ->label('Faculty')
                    ->options(fn ($get) => $get('school_id')
                        ? User::role('Faculty')->where('school_id', $get('school_id'))->pluck('name', 'id')
                        : [])
                    ->required()
                    ->searchable()
                    ->preload()
                    ->rules([
                        'required',
                        fn ($get, $record) => function (string $attribute, $value, $fail) use ($get, $record) {
                            $classId = $get('class_id');
                            $studentId = $get('student_id');
                            $subjectId = $get('subject_id');
                            $teacherId = $value;
                            $date = $get('date');

                            if (!$subjectId || !$teacherId || !$date) return;
                            if (!$classId && !$studentId) return;

                            $query = StudentAttendance::query()
                                ->where('subject_id', $subjectId)
                                ->where('teacher_id', $teacherId)
                                ->where('date', $date);

                            if ($classId) {
                                $query->where('class_id', $classId);
                            } else {
                                $query->where('student_id', $studentId);
                            }

                            if ($record) {
                                $query->where('id', '!=', $record->id);
                            }

                            if ($query->exists()) {
                                $fail('Already student attendance created for this selection.');
                            }
                        },
                    ]),

                Repeater::make('attendance_list')
                    ->label('Student Attendance List')
                    ->schema([
                        Checkbox::make('is_selected')
                            ->label('Mark?')
                            ->required()
                            ->default(false),

                        Hidden::make('student_id'),

                        TextInput::make('student_name')
                            ->label('Student')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('status')
                            ->options([
                                'present'   => 'Present',
                                'absent'    => 'Absent',
                                'late'      => 'Late',
                                'half_day'  => 'Half Day',
                            ])
                            ->default('present')
                            ->required(),

                        Textarea::make('remarks')
                            ->rows(1),
                    ])
                    ->columns(5)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->visible(fn ($get) => filled($get('class_id')))   
                    ->columnSpanFull(),

                Select::make('status')
                    ->options([
                        'present'   => 'Present',
                        'absent'    => 'Absent',
                        'late'      => 'Late',
                        'half_day'  => 'Half Day',
                    ])
                    ->visible(fn ($get) => !filled($get('class_id')))
                    ->required(fn ($get) => !filled($get('class_id'))),

                Textarea::make('remarks')
                    ->columnSpanFull()
                    ->visible(fn ($get) => !filled($get('class_id'))),
            ]);
    }
}