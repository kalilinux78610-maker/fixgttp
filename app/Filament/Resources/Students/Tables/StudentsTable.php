<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\ViewAction;
use App\Models\School;
use Filament\Tables\Columns\ImageColumn;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Profile')
                    ->disk('public')
                    ->circular()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('institute')
                    ->label('Institute')
                    ->formatStateUsing(fn(string $state): string => ucfirst($state))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'school' => 'primary',
                        'college' => 'success',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('school.name')
                    ->label('Institute Name')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                // TextColumn::make('admission_number')
                //     ->label('Admission Number')
                //     ->searchable()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('schoolClass.name')
                    ->label('Class')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('section')
                    ->label('Section')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('program')
                    ->label('Program')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('department')
                    ->label('Department')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('semester')
                    ->label('Semester')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('roll_number')
                    ->label('Roll Number')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                Filter::make('institute_filter')
                    ->hidden(function() {
                        /** @var \App\Models\User|null $user */
                        $user = \Illuminate\Support\Facades\Auth::user();
                        return $user?->hasAnyRole(['Principal', 'Faculty']);
                    })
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
                            ->options(function () {
                                /** @var \App\Models\User $user */
                                $user = \Illuminate\Support\Facades\Auth::user();
                                $query = School::where('institute', 'school');
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    // No restriction
                                } elseif ($user->coordinatedSchools()->exists()) {
                                    $query->where('national_coordinator_id', $user->id);
                                } elseif ($user->school_id) {
                                    $query->where('id', $user->school_id);
                                }
                                return $query->pluck('name', 'id')->toArray();
                            })
                            ->visible(fn($get) => $get('type') === 'school')
                            ->searchable(),
                        Select::make('college_id')
                            ->label('Select College Name')
                            ->options(function () {
                                /** @var \App\Models\User $user */
                                $user = \Illuminate\Support\Facades\Auth::user();
                                $query = School::where('institute', 'college');
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    // No restriction
                                } elseif ($user->coordinatedSchools()->exists()) {
                                    $query->where('national_coordinator_id', $user->id);
                                } elseif ($user->school_id) {
                                    $query->where('id', $user->school_id);
                                }
                                return $query->pluck('name', 'id')->toArray();
                            })
                            ->visible(fn($get) => $get('type') === 'college')
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['type'], fn($q) => $q->where('institute', $data['type']))
                            ->when($data['school_id'], fn($q) => $q->where('school_id', $data['school_id']))
                            ->when($data['college_id'], fn($q) => $q->where('school_id', $data['college_id']));
                    }),
                     Filter::make('class_filter')
                    ->label('Class')
                    ->visible(function() {
                        /** @var \App\Models\User|null $user */
                        $user = \Illuminate\Support\Facades\Auth::user();
                        return $user?->hasAnyRole(['Principal', 'Faculty']);
                    })
                    ->form([
                        Select::make('class_id')
                            ->label('Select Class')
                            ->options(function () {
                                /** @var \App\Models\User $user */
                                $user = \Illuminate\Support\Facades\Auth::user();

                                return \App\Models\SchoolClass::where('school_id', $user->school_id)
                                    ->get()
                                    ->mapWithKeys(function ($class) {
                                        $label = $class->name
                                            . ($class->section ? ' - ' . $class->section : '')
                                            . ' (AY ' . $class->academic_year . ')';

                                        return [$class->id => $label];
                                    })
                                    ->toArray();
                            })
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['class_id'], function ($q, $classId) {
                            return $q->where('class_id', $classId);
                        });
                    }),
                // SelectFilter::make('class_id')
                //     ->label('Class / Program')
                //     ->options(function () {
                //         return \App\Models\SchoolClass::all()->mapWithKeys(function ($schoolClass) {
                //             return [$schoolClass->id => $schoolClass->name ?? $schoolClass->program ?? 'Unknown'];
                //         })->toArray();
                //     }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->slideOver()
                    ->mutateRecordDataUsing(function (array $data, \App\Models\Student $record): array {
                        $data['name'] = $record->user?->name;
                        $data['email'] = $record->user?->email;
                        $data['passport_number'] = $record->user?->passport_number;
                        $data['passport_expiry'] = $record->user?->passport_expiry;
                        $data['is_alumni'] = $record->user?->is_alumni;
                        return $data;
                    }),
                EditAction::make()->slideOver(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('promote_students')
                        ->label('Promote Students')
                        ->icon('heroicon-o-academic-cap')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Promote Selected Students')
                        ->modalDescription('Select the new academic year and class for the selected students.')
                        ->form([
                            Select::make('academic_year')
                                ->label('Select New Academic Year')
                                ->options(function () {
                                    return \App\Models\SchoolClass::whereNotNull('academic_year')
                                        ->distinct()
                                        ->pluck('academic_year', 'academic_year')
                                        ->toArray();
                                })
                                ->required()
                                ->live()
                                ->afterStateUpdated(fn(\Filament\Schemas\Components\Utilities\Set $set) => $set('new_class_id', null)),
                            Select::make('new_class_id')
                                ->label('Select New Class')
                                ->options(function (\Filament\Schemas\Components\Utilities\Get $get) {
                                    if (!$get('academic_year'))
                                        return [];
                                    /** @var \App\Models\User $user */
                                    $user = \Illuminate\Support\Facades\Auth::user();
                                    $query = \App\Models\SchoolClass::where('academic_year', $get('academic_year'));

                                    if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                        // All
                                    } elseif ($user->coordinatedSchools()->exists()) {
                                        $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
                                        $query->whereIn('school_id', $schoolIds);
                                    } else {
                                        $query->where('school_id', $user->school_id);
                                    }

                                    return $query->get()->mapWithKeys(function ($class) {
                                        $label = $class->institute === 'school'
                                            ? "{$class->name} - Sec {$class->section}"
                                            : "{$class->program} - Dept {$class->department} - Sem {$class->semester}";
                                        return [$class->id => "{$class->school->name} | {$label}"];
                                    })->toArray();
                                })
                                ->required()
                                ->searchable(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data): void {
                            $newClass = \App\Models\SchoolClass::find($data['new_class_id']);
                            if (!$newClass)
                                return;

                            $alreadySameYear = [];
                            $promoted = 0;

                            foreach ($records as $record) {
                                $currentAcademicYear = $record->schoolClass?->academic_year;

                                if ($currentAcademicYear === $newClass->academic_year && $record->class_id === $newClass->id) {
                                    $alreadySameYear[] = $record->user?->name ?? "Student #{$record->id}";
                                    continue;
                                }

                                $record->update([
                                    'class_id' => $newClass->id,
                                    'section' => $newClass->section,
                                    'program' => $newClass->program,
                                    'department' => $newClass->department,
                                    'semester' => $newClass->semester,
                                    'institute' => $newClass->institute,
                                    'school_id' => $newClass->school_id,
                                ]);

                                $promoted++;
                            }

                            if (!empty($alreadySameYear)) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Already in same class!')
                                    ->body('These students are already in this class & year: ' . implode(', ', $alreadySameYear))
                                    ->warning()
                                    // ->persistent()
                                    ->send();
                            }

                            if ($promoted > 0) {
                                \Filament\Notifications\Notification::make()
                                    ->title("{$promoted} student(s) promoted successfully!")
                                    ->success()
                                    ->send();
                            }

                            if ($promoted === 0 && empty($alreadySameYear)) {
                                \Filament\Notifications\Notification::make()
                                    ->title('No students were promoted.')
                                    ->warning()
                                    ->send();
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('heroicon-o-document-text')
                        ->url(fn($livewire) => route('export.students', array_filter([
                            'format' => 'csv',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'user.name', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $allCols = ['institute', 'user.name', 'admission_number', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $tableColumns = $livewire->tableColumns ?? [];
                                if (!empty($tableColumns)) {
                                    $visible = [];
                                    foreach ($tableColumns as $item) {
                                        if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                                            $visible[] = $item['name'];
                                        }
                                    }
                                    $visible = array_intersect($allCols, $visible);
                                } else {
                                    $visible = $defaultVisible;
                                }
                                return implode(',', $visible);
                            })($livewire),
                            'page' => $livewire->getTablePage(),
                            'per_page' => $livewire->tableRecordsPerPage ?? 10,
                        ])))
                        ->openUrlInNewTab(),
                    Action::make('export_excel')
                        ->label('Excel')
                        ->icon('heroicon-o-table-cells')
                        ->url(fn($livewire) => route('export.students', array_filter([
                            'format' => 'xlsx',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'user.name', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $allCols = ['institute', 'user.name', 'admission_number', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $tableColumns = $livewire->tableColumns ?? [];
                                if (!empty($tableColumns)) {
                                    $visible = [];
                                    foreach ($tableColumns as $item) {
                                        if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                                            $visible[] = $item['name'];
                                        }
                                    }
                                    $visible = array_intersect($allCols, $visible);
                                } else {
                                    $visible = $defaultVisible;
                                }
                                return implode(',', $visible);
                            })($livewire),
                            'page' => $livewire->getTablePage(),
                            'per_page' => $livewire->tableRecordsPerPage ?? 10,
                        ])))
                        ->openUrlInNewTab(),
                    Action::make('export_pdf')
                        ->label('PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn($livewire) => route('export.students', array_filter([
                            'format' => 'pdf',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'user.name', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $allCols = ['institute', 'user.name', 'admission_number', 'school.name', 'schoolClass.name', 'section', 'program', 'department', 'semester', 'roll_number', 'is_active'];
                                $tableColumns = $livewire->tableColumns ?? [];
                                if (!empty($tableColumns)) {
                                    $visible = [];
                                    foreach ($tableColumns as $item) {
                                        if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                                            $visible[] = $item['name'];
                                        }
                                    }
                                    $visible = array_intersect($allCols, $visible);
                                } else {
                                    $visible = $defaultVisible;
                                }
                                return implode(',', $visible);
                            })($livewire),
                            'page' => $livewire->getTablePage(),
                            'per_page' => $livewire->tableRecordsPerPage ?? 10,
                        ])))
                        ->openUrlInNewTab(),
                ])
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->button()
                    ->color('primary'),
            ]);
    }
}
