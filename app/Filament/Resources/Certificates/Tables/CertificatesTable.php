<?php

namespace App\Filament\Resources\Certificates\Tables;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;

class CertificatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 ImageColumn::make('background')
                    ->label('Background')
                     ->disk('public')
                     
                    ->toggleable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('sub_title')
                    ->label('Sub Title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                ImageColumn::make('signature')
                     ->disk('public')
                    ->label('Signature')
                    ->toggleable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn($state) => $state)
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('school_id')
                    ->relationship('school', 'name'),
                SelectFilter::make('student_id')
                    ->relationship('student', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                // ActionGroup::make([
                //     Action::make('export_csv')
                //         ->label('CSV')
                //         ->icon('heroicon-o-document-text')
                //         ->url(fn($livewire) => route('export.certificates', array_filter([
                //             'format'  => 'csv',
                //             'search'  => $livewire->tableSearch ?? null,
                //             'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                //             'columns' => (function($livewire) {
                //                 $defaultVisible = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $allCols = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $tableColumns = $livewire->tableColumns ?? [];
                //                 if (!empty($tableColumns)) {
                //                     $visible = [];
                //                     foreach ($tableColumns as $item) {
                //                         if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                //                             $visible[] = $item['name'];
                //                         }
                //                     }
                //                     $visible = array_intersect($allCols, $visible);
                //                 } else {
                //                     $visible = $defaultVisible;
                //                 }
                //                 return implode(',', $visible);
                //             })($livewire),
                //         ])))
                //         ->openUrlInNewTab(),
                //     Action::make('export_excel')
                //         ->label('Excel')
                //         ->icon('heroicon-o-table-cells')
                //         ->url(fn($livewire) => route('export.certificates', array_filter([
                //             'format'  => 'xlsx',
                //             'search'  => $livewire->tableSearch ?? null,
                //             'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                //             'columns' => (function($livewire) {
                //                 $defaultVisible = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $allCols = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $tableColumns = $livewire->tableColumns ?? [];
                //                 if (!empty($tableColumns)) {
                //                     $visible = [];
                //                     foreach ($tableColumns as $item) {
                //                         if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                //                             $visible[] = $item['name'];
                //                         }
                //                     }
                //                     $visible = array_intersect($allCols, $visible);
                //                 } else {
                //                     $visible = $defaultVisible;
                //                 }
                //                 return implode(',', $visible);
                //             })($livewire),
                //         ])))
                //         ->openUrlInNewTab(),
                //     Action::make('export_pdf')
                //         ->label('PDF')
                //         ->icon('heroicon-o-document-arrow-down')
                //         ->url(fn($livewire) => route('export.certificates', array_filter([
                //             'format'  => 'pdf',
                //             'search'  => $livewire->tableSearch ?? null,
                //             'filters' => !empty($livewire->tableFilters) ? json_encode($livewire->tableFilters) : null,
                //             'columns' => (function($livewire) {
                //                 $defaultVisible = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $allCols = ['background', 'title', 'sub_title', 'signature', 'description'];
                //                 $tableColumns = $livewire->tableColumns ?? [];
                //                 if (!empty($tableColumns)) {
                //                     $visible = [];
                //                     foreach ($tableColumns as $item) {
                //                         if (($item['type'] ?? '') === 'column' && ($item['isToggled'] ?? false)) {
                //                             $visible[] = $item['name'];
                //                         }
                //                     }
                //                     $visible = array_intersect($allCols, $visible);
                //                 } else {
                //                     $visible = $defaultVisible;
                //                 }
                //                 return implode(',', $visible);
                //             })($livewire),
                //         ])))
                //         ->openUrlInNewTab(),
                // ])
                // ->label('Download')
                // ->icon('heroicon-o-arrow-down-tray')
                // ->button()
                // ->color('primary'),
            ]);
    }
}
