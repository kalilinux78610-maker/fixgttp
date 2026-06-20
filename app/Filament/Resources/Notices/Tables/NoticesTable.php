<?php

namespace App\Filament\Resources\Notices\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Models\School;
use Filament\Actions\ViewAction;
use Illuminate\Support\Facades\Auth;

class NoticesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('institute')
                    ->badge()
                    ->label('Institute Type')
                    ->color(fn(string $state): string => match ($state) {
                        'school' => 'info',
                        'college' => 'warning',
                        'both' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'school' => 'School',
                        'college' => 'College',
                        'both' => 'Both',
                        default => $state,
                    })
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('school_ids')
                    ->label('Institutes')
                    ->badge()
                    ->state(function ($record) {
                        if (empty($record->school_ids))
                            return 'Global';

                        static $schoolNames = null;
                        if ($schoolNames === null) {
                            $schoolNames = \App\Models\School::pluck('name', 'id');
                        }

                        return collect($record->school_ids)
                            ->map(fn($id) => $schoolNames[$id] ?? null)
                            ->filter()
                            ->toArray();
                    })
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'news' => 'info',
                        'event' => 'warning',
                        'announcement' => 'success',
                        'alert' => 'danger',
                        default => 'gray',
                    })
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('target_audience')
                    ->badge()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('publish_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('createdBy.name')
                    ->label('Author')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'news' => 'News',
                        'event' => 'Event',
                        'announcement' => 'Announcement',
                        'alert' => 'Alert',
                    ]),

                Filter::make('institute_filter')
                    ->hidden(function () {
                        /** @var \App\Models\User $user */
                        $user = Auth::user();
                        return $user->hasAnyRole(['Principal', 'Faculty']);
                    })
                    ->form([
                        Select::make('institute_type')
                            ->label('Institute Type')
                            ->options([
                                'school' => 'School',
                                'college' => 'College',
                                'both' => 'Both',
                            ])
                            ->live(),

                        Select::make('school_id')
                            ->label('Select School')
                            ->options(function () {
                                /** @var \App\Models\User $user */
                                $user = Auth::user();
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
                            ->visible(fn($get) => in_array($get('institute_type'), ['school', 'both']))
                            ->multiple()
                            ->searchable(),

                        Select::make('college_id')
                            ->label('Select College')
                            ->options(function () {
                                /** @var \App\Models\User $user */
                                $user = Auth::user();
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
                            ->visible(fn($get) => in_array($get('institute_type'), ['college', 'both']))
                            ->multiple()
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {

                        $instituteType = $data['institute_type'] ?? null;
                        $schoolIds = $data['school_id'] ?? [];
                        $collegeIds = $data['college_id'] ?? [];

                        return $query
                            ->when($instituteType, function ($q) use ($instituteType) {
                                if ($instituteType === 'both') {
                                    $q->where('institute', 'both');
                                } else {
                                    $q->whereIn('institute', [$instituteType, 'both']);
                                }
                            })
                            ->when(!empty($schoolIds), function ($q) use ($schoolIds) {
                                $q->where(function ($sub) use ($schoolIds) {
                                    foreach ($schoolIds as $id) {
                                        $sub->orWhereJsonContains('school_ids', (int) $id);
                                    }
                                });
                            })
                            ->when(!empty($collegeIds), function ($q) use ($collegeIds) {
                                $q->where(function ($sub) use ($collegeIds) {
                                    foreach ($collegeIds as $id) {
                                        $sub->orWhereJsonContains('college_ids', (int) $id);
                                    }
                                });
                            });
                    }),
                SelectFilter::make('target_audience')
                    ->options([
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'parents' => 'Parents',
                        'coordinators' => 'Coordinators',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->slideOver(),
                EditAction::make()->slideOver(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('phosphor-file-text')
                        ->url(fn($livewire) => route('export.notices', array_filter([
                            'format' => 'csv',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'createdBy.name'];
                                $allCols = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'expires_at', 'createdBy.name'];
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
                        ->url(fn($livewire) => route('export.notices', array_filter([
                            'format' => 'xlsx',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'createdBy.name'];
                                $allCols = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'expires_at', 'createdBy.name'];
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
                        ->url(fn($livewire) => route('export.notices', array_filter([
                            'format' => 'pdf',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'createdBy.name'];
                                $allCols = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'expires_at', 'createdBy.name'];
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
                    ->color('primary')
                    ->extraAttributes(['class' => '[&_svg]:!text-white [&_svg]:!stroke-white [&_svg]:!fill-white']),
            ]);
    }
}