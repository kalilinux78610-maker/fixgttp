<?php

namespace App\Filament\Resources\Homework\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class HomeworkTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('school.name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                \Filament\Tables\Columns\TextColumn::make('teacher.name')
                    ->sortable()
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('class.name')
                    ->sortable()
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('subject.name')
                    ->sortable()
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
