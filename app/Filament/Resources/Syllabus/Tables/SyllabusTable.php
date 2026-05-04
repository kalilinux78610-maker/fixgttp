<?php

namespace App\Filament\Resources\Syllabus\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
class SyllabusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('academic_year')
                    ->sortable(),
                TextColumn::make('school.name')
                    ->label('School')
                    ->placeholder('Global Template')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active'),
            ])
            ->recordActions([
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
                        ->url(fn() => route('export.syllabus', ['format' => 'csv']))
                        ->openUrlInNewTab(),
                    Action::make('export_excel')
                        ->label('Excel')
                        ->icon('heroicon-o-table-cells')
                        ->url(fn() => route('export.syllabus', ['format' => 'xlsx']))
                        ->openUrlInNewTab(),
                    Action::make('export_pdf')
                        ->label('PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn() => route('export.syllabus', ['format' => 'pdf']))
                        ->openUrlInNewTab(),
                ])
                ->label('Download')
                ->icon('heroicon-o-arrow-down-tray')
                ->button()
                ->color('primary'),
            ]);
    }
}
