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
                EditAction::make()
                    ->visible(function ($record) {
                        $authUser = auth()->user();

                        if ($authUser->hasRole('Super Admin')) {
                            return true;
                        }

                        if ($authUser->hasRole('Admin')) {
                            return ! $record->hasRole('Super Admin');
                        }

                        if ($authUser->hasRole('Principal')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin','National Coordinator']);
                        }

                        if ($authUser->hasRole('National Coordinator')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin']);
                        }

                        if ($authUser->hasRole('Faculty')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin', 'Principal', 'Faculty']);
                        }

                        return false;
                    }),

                DeleteAction::make()
                    ->visible(function ($record) {
                        $authUser = auth()->user();

                        if ($authUser->hasRole('Super Admin')) {
                            return true;
                        }

                        if ($authUser->hasRole('Admin')) {
                            return ! $record->hasRole('Super Admin');
                        }

                        if ($authUser->hasRole('Principal')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin','National Coordinator']);
                        }

                        if ($authUser->hasRole('National Coordinator')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin']);
                        }

                        if ($authUser->hasRole('Faculty')) {
                            return ! $record->hasAnyRole(['Super Admin', 'Admin', 'Principal', 'Faculty']);
                        }

                        return false;
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
