<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\Pages;
use App\Models\Course;
use App\Models\Module;
use App\Models\School;
use App\Models\Student;
use App\Support\CurriculumApi;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms;
use Filament\Tables\Filters\Filter;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Filament\Resources\Pages\ListRecords;
class StudentReportResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $slug = 'student-reports';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $navigationLabel = 'Student Progress Reports';

    protected static ?string $pluralModelLabel = 'Student Reports';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('user.name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('admission_number')
                    ->label('ID / Roll / Enrollment No')
                    ->state(function ($record) {
                        if (strtolower($record?->institute) === 'school') {
                            return $record->roll_number;
                        }
                        return $record->admission_number;
                    })
                    ->searchable(),
                TextColumn::make('school.name')
                    ->label('Institute')
                    ->searchable()
                    ->visible(fn ($record) => strtolower($record?->institute) === 'school'),
                TextColumn::make('school.name')
                    ->label('Institute Name')
                    ->searchable()
                    ->visible(fn ($record) => strtolower($record?->institute) !== 'school'),
                TextColumn::make('progress')
                    ->label('Modules Completed')
                    ->state(function ($record) {
                        $courseId = request()->query('tableFilters')['course_id']['value'] ?? null;
                        
                        if ($courseId) {
                            $course = Course::with('modules.submodules')->find($courseId);
                            if (! $course) {
                                return '0 / 0';
                            }

                            $total = $course->modules->count();
                            $completed = $course->modules->filter(
                                fn (Module $module): bool => $module->isCompletedByUser($record->user_id)
                            )->count();

                            return "{$completed} / {$total}";
                        }

                        $courses = Course::query()
                            ->visibleInStudentReport($record)
                            ->with('modules.submodules')
                            ->get();

                        $total = $courses->sum(fn (Course $course): int => $course->modules->count());
                        $completed = $courses->sum(
                            fn (Course $course): int => $course->modules->filter(
                                fn (Module $module): bool => $module->isCompletedByUser($record->user_id)
                            )->count()
                        );

                        return "{$completed} / {$total} units";
                    })
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                SelectFilter::make('course_id')
                    ->label('Course')
                    ->options(Course::all()->pluck('title', 'id'))
                    ->query(function (Builder $query, array $data) {
                        if (empty($data['value'])) return;
                        $query->whereHas('user.studentProgress', function($q) use ($data) {
                            $q->where('course_id', $data['value']);
                        });
                    }),
                Filter::make('institute_filter')
                    ->hidden(fn () => auth()->user()->hasAnyRole(['Principal', 'Faculty']))
                    ->form([
                        Select::make('type')
                            ->label('Institute Type')
                            ->options([
                                'school' => 'School',
                                'college' => 'College',
                            ])
                            ->live(),
                        Select::make('school_id')
                            ->label('Select School')
                            ->options(School::where('institute', 'school')->pluck('name', 'id'))
                            ->visible(fn ($get) => $get('type') === 'school')
                            ->searchable(),
                        Select::make('college_name')
                            ->label('Select College Name')
                            ->options(School::where('institute', 'college')->pluck('name', 'name'))
                            ->visible(fn ($get) => $get('type') === 'college')
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['type'], fn ($q) => $q->where('institute', $data['type']))
                            ->when($data['school_id'], fn ($q) => $q->where('school_id', $data['school_id']))
                            ->when($data['college_name'], function ($q) use ($data) {
                                // Find the school ID for the given college name to filter students properly
                                $college = School::where('name', $data['college_name'])->first();
                                if ($college) {
                                    $q->where('school_id', $college->id);
                                }
                            });
                    }),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (empty($data['value'])) return;
                        $query->whereHas('user.studentProgress', function($q) use ($data) {
                            $q->where('status', $data['value']);
                        });
                    }),
            ])
            ->actions([
                Action::make('viewProgress')
                    ->label('View Progress')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Student Progress Details')
                    ->modalWidth('4xl')
                    ->action(function ($record, array $data) {
                        // Handled in modal
                    })
                    ->modalContent(function ($record) {
                        $student = $record->load(['user', 'school', 'schoolClass']);
                        $courses = Course::query()
                            ->visibleInStudentReport($student)
                            ->withCurriculum()
                            ->get();

                        return view('filament.resources.student-report.progress-modal', [
                            'student' => $student,
                            'courses' => $courses,
                            'submissions' => CurriculumApi::indexSubmissionsForUser(
                                $student->user_id,
                                $courses->pluck('id')
                            ),
                            'mcqPassed' => CurriculumApi::indexPassedMcqForUser(
                                $student->user_id,
                                $courses->pluck('id')
                            ),
                        ]);
                    }),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('user.studentProgress');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentReports::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view_student_reports') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create_student_reports') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('edit_student_reports') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('delete_student_reports') ?? false;
    }
}

