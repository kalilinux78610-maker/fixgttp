<?php

namespace App\Filament\Resources\Schools\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
class SchoolsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->contentGrid([
                'sm' => 1,
                'md' => 2,
                'xl' => 3,
            ])
            ->recordClasses(fn () => 'saas-card')
            ->emptyStateHeading('No institutes found')
            ->emptyStateDescription('Start by registering a new institute to populate your dashboard.')
            ->emptyStateIcon('heroicon-o-building-library')
            ->columns([
                \Filament\Tables\Columns\Layout\View::make('filament.tables.components.institute-card')
                    ->components([
                        ImageColumn::make('logo'),
                        TextColumn::make('institute')->searchable(),
                        TextColumn::make('name')->searchable(),
                        TextColumn::make('address')->searchable(),
                        TextColumn::make('phone')->searchable(),
                        TextColumn::make('email')->searchable(),
                        TextColumn::make('principals.name')->searchable(),
                        TextColumn::make('nationalCoordinators.name')->searchable(),
                    ]),
            ])
            ->filtersFormColumns(2)
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('institute')
                    ->label('Type')
                    ->options([
                        'school' => 'School',
                        'college' => 'College',
                    ]),
                \Filament\Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    // Assuming 'is_active' exists or is handled. Remove if column does not exist.
            ])
            ->recordActions([
                ViewAction::make()->iconButton()->slideOver(),
                EditAction::make()->iconButton()->slideOver(),
                DeleteAction::make()->iconButton()
                    ->hidden(fn(\App\Models\School $record) => $record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists())
                    ->before(function ($action, \App\Models\School $record) {
                        if ($record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Cannot delete institute')
                                ->body('This institute cannot be deleted because it has associated students, faculties, or classes.')
                                ->send();

                            $action->halt();
                        }
                    })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function ($action, \Illuminate\Database\Eloquent\Collection $records) {
                            $cannotDelete = $records->filter(function ($record) {
                                return $record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists();
                            });

                            if ($cannotDelete->isNotEmpty()) {
                                \Filament\Notifications\Notification::make()
                                    ->warning()
                                    ->title('Action cancelled')
                                    ->body('One or more selected institutes have associated students, faculties, or classes and cannot be deleted.')
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('phosphor-file-text')
                        ->url(fn($livewire) => route('export.schools', array_filter([
                            'format' => 'csv',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name'];
                                $allCols = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name', 'created_at', 'updated_at'];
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
                        ->url(fn($livewire) => route('export.schools', array_filter([
                            'format' => 'xlsx',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name'];
                                $allCols = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name', 'created_at', 'updated_at'];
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
                        ->url(fn($livewire) => route('export.schools', array_filter([
                            'format' => 'pdf',
                            'search' => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function ($livewire) {
                                $defaultVisible = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name'];
                                $allCols = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name', 'created_at', 'updated_at'];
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