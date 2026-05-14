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

class FacultiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('school.name')
                    ->sortable(),
                TextColumn::make('department')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('school_id')
                    ->label('School')
                    ->relationship('school', 'name', fn ($query) => $query->whereNotNull('name')),
                SelectFilter::make('class_id')
                    ->label('Class / Program')
                    ->options(function () {
                        return \App\Models\SchoolClass::all()->mapWithKeys(function ($schoolClass) {
                            return [$schoolClass->id => $schoolClass->name ?? $schoolClass->program ?? 'Unknown'];
                        })->toArray();
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
