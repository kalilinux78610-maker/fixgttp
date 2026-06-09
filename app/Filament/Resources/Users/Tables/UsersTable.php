<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
         ->modifyQueryUsing(function ($query) {
        $query->whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['Student', 'Faculty']);
        });
    })
            ->columns([
                ImageColumn::make('avatar')
                    ->getStateUsing(fn ($record) => $record->avatar
                        ? asset('storage/' . $record->avatar)
                        : null
                    )
                    ->width(40)
                    ->height(40)
                    ->circular(),
                TextColumn::make('name')
                    ->searchable(),
             
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Mobile')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge(),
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
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()                   
                ]),
            ]);
    }
}
