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
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->disk('public')
                    
                    ->width(50)
                    ->height(50)
                    ->toggleable(isToggledHiddenByDefault: false),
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

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('address')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->address)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: false),


               TextColumn::make('phone')
                    ->toggleable(isToggledHiddenByDefault: false),
               TextColumn::make('email')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('principal.name')
                    ->label('Principal Name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),


                TextColumn::make('nationalCoordinator.name')
                    ->label('National Coordinator')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),



                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (\App\Models\School $record) => $record->students()->exists() || $record->faculties()->exists() || $record->classes()->exists())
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
                        ->icon('heroicon-o-document-text')
                        ->url(fn($livewire) => route('export.schools', array_filter([
                            'format'  => 'csv',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name'];
                                $allCols = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name','created_at','updated_at'];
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
                            'format'  => 'xlsx',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name'];
                                $allCols = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name','created_at','updated_at'];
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
                            'format'  => 'pdf',
                            'search'  => $livewire->tableSearch ?? null,
                            'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                            'columns' => (function($livewire) {
                                $defaultVisible = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name'];
                                $allCols = ['institute','name','address','phone','email','principal.name','nationalCoordinator.name','created_at','updated_at'];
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