<?php

namespace App\Filament\Resources\Faculties\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Models\School;
use Filament\Actions\ActionGroup;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use App\Models\Section;
class FacultiesTable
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
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('class_id')
                    ->label('class')
                    ->formatStateUsing(function ($state) {
                        $class = \App\Models\SchoolClass::find($state);
                        return $class ? $class->name : 'N/A';
                    })
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('section')
                    ->label('section')

                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('program')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('department')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('semester')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Filter::make('institute_filter')
                    ->hidden(fn() => auth()->user()->hasAnyRole(['Principal', 'Faculty']))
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
                            ->visible(fn($get) => $get('type') === 'school')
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
                            ->visible(fn($get) => $get('type') === 'college')
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['type'], fn($q) => $q->where('institute', $data['type']))
                            ->when($data['school_id'], fn($q) => $q->where('school_id', $data['school_id']))
                            ->when($data['college_id'], fn($q) => $q->where('school_id', $data['college_id']));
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
                    ->mutateRecordDataUsing(function (array $data, \App\Models\Faculty $record): array {
                        $data['name'] = $record->user?->name;
                        $data['email'] = $record->user?->email;
                        $data['passport_number'] = $record->user?->passport_number;
                        $data['passport_expiry'] = $record->user?->passport_expiry;
                        return $data;
                    })->slideOver(),
                EditAction::make()->slideOver(),
                DeleteAction::make()->visible(fn() => auth()->user()->can('delete_faculties')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn() => auth()->user()->can('delete_faculties')),
                ]),
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('heroicon-o-document-text')
                        ->url(fn($livewire) => route('export.faculties', array_filter([
                            'format' => 'csv',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
                                $allCols = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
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
                        ->url(fn($livewire) => route('export.faculties', array_filter([
                            'format' => 'xlsx',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
                                $allCols = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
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
                        ->url(fn($livewire) => route('export.faculties', array_filter([
                            'format' => 'pdf',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
                                $allCols = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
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
