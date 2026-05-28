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

class SchoolsTable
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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