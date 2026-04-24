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

class NoticesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('school.name')
                    ->label('School')
                    ->placeholder('Global')
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'news' => 'info',
                        'event' => 'warning',
                        'announcement' => 'success',
                        'alert' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('target_audience')
                    ->badge()
                    ->sortable(),
                // IconColumn::make('send_push')
                //     ->boolean()
                //     ->label('Push'),
                TextColumn::make('publish_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('createdBy.name')
                    ->label('Author')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'news' => 'News',
                        'event' => 'Event',
                        'announcement' => 'Announcement',
                        'alert' => 'Alert',
                    ]),
                SelectFilter::make('target_audience')
                    ->options([
                        'all' => 'All',
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'parents' => 'Parents',
                        'coordinators' => 'Coordinators',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                Action::make('export_notices')
                    ->label('Download Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->url(fn() => route('export.notices'))
                    ->openUrlInNewTab(),
            ]);
    }
}
