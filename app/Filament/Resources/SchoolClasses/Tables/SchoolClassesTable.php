<?php

namespace App\Filament\Resources\SchoolClasses\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Models\School;

class SchoolClassesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institute')
                        ->label('Institute')
                        ->formatStateUsing(fn (string $state): string => ucfirst($state))
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'school' => 'primary',
                            'college' => 'success',
                            default => 'gray',
                        })
                        ->searchable()
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: false), 
                TextColumn::make('school.name')
                    ->label('Name ')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('name')
                    ->label('Class Name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('section')
                    ->label('Section')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('program')
                    ->label('Program')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('department')
                    ->label('Department')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('semester')
                    ->label('Semester')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

              

                

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                Filter::make('institute_filter')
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
                                $user = auth()->user();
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
                            ->visible(fn ($get) => $get('type') === 'school')
                            ->searchable(),
                        Select::make('college_id')
                            ->label('Select College Name')
                            ->options(function () {
                                $user = auth()->user();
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
                            ->visible(fn ($get) => $get('type') === 'college')
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['type'], fn ($q) => $q->where('institute', $data['type']))
                            ->when($data['school_id'], fn ($q) => $q->where('school_id', $data['school_id']))
                            ->when($data['college_id'], fn ($q) => $q->where('school_id', $data['college_id']));
                    }),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (\App\Models\SchoolClass $record) => $record->students()->exists() || $record->hasFaculties())
                    ->before(function ($action, \App\Models\SchoolClass $record) {
                        if ($record->students()->exists() || $record->hasFaculties()) {
                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Cannot delete class')
                                ->body('This class cannot be deleted because it has associated students or faculties.')
                                ->send();
                            
                            $action->halt();
                        }
                    }),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function ($action, \Illuminate\Database\Eloquent\Collection $records) {
                            $cannotDelete = $records->filter(function ($record) {
                                return $record->students()->exists() || $record->hasFaculties();
                            });
                            
                            if ($cannotDelete->isNotEmpty()) {
                                \Filament\Notifications\Notification::make()
                                    ->warning()
                                    ->title('Action cancelled')
                                    ->body('One or more selected classes have associated students or faculties and cannot be deleted.')
                                    ->send();
                                
                                $action->halt();
                            }
                        }),
                ]),
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('heroicon-o-document-text')
                        ->url(fn($livewire) => route('export.classes', array_filter([
                            'format'  => 'csv',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section'];
                                $allCols = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section', 'created_at'];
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
                        ->url(fn($livewire) => route('export.classes', array_filter([
                            'format'  => 'xlsx',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section'];
                                $allCols = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section', 'created_at'];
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
                        ->url(fn($livewire) => route('export.classes', array_filter([
                            'format'  => 'pdf',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section'];
                                $allCols = ['institute', 'school.name', 'name', 'department', 'semester', 'program', 'section', 'created_at'];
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
            ])

            ->defaultSort('name', 'asc');
    }
}