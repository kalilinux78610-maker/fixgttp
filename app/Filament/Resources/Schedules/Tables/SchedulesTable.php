<?php

namespace App\Filament\Resources\Schedules\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school.name')
                    ->sortable(),
                TextColumn::make('class_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('subject')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('faculty.name')
                    ->sortable(),
                TextColumn::make('day_of_week')
                    ->label('Day')
                    ->formatStateUsing(fn($state) => [
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ][$state] ?? '-')
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderBy('day_of_week', $direction);
                    }),
                TextColumn::make('start_time')
                    ->time('H:i'),
                TextColumn::make('end_time')
                    ->time('H:i'),
                TextColumn::make('schedule_date')
                    ->date()
                    ->placeholder('Recurring')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('school_id')
                    ->relationship('school', 'name'),
                SelectFilter::make('faculty_id')
                    ->relationship('faculty', 'name'),
                TernaryFilter::make('is_recurring')
                    ->placeholder('All')
                    ->trueLabel('Recurring only')
                    ->falseLabel('One-off only')
                    ->queries(
                        true: fn($query) => $query->whereNull('schedule_date'),
                        false: fn($query) => $query->whereNotNull('schedule_date'),
                    ),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                Action::make('export_schedules')
                    ->label('Download Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->url(fn() => route('export.schedules'))
                    ->openUrlInNewTab(),
            ]);
    }
}
