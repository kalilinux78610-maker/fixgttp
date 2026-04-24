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
use Filament\Actions\Action;
class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('admission_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('school.name')
                    ->sortable(),
                TextColumn::make('schoolClass.name')
                    ->label('Class')
                    ->sortable(),
                TextColumn::make('roll_number')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('school_id')
                    ->relationship('school', 'name'),
                SelectFilter::make('class_id')
                    ->relationship('schoolClass', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                Action::make('export_students')
                    ->label('Download Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->url(fn() => route('export.students'))
                    ->openUrlInNewTab(),
            ]);
    }
}
