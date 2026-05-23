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
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Models\School;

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
                Filter::make('institute_filter')
                    ->form([
                        Select::make('type')
                            ->label('Institute Type')
                            ->options([
                                'school' => 'School',
                                'college' => 'College',
                            ])
                            ->live(),
                        Select::make('school_id')
                            ->label('Select School')
                            ->options(function () {
                                $user = auth()->user();
                                $query = School::where('institute', 'school');
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    // No restriction
                                } elseif ($user->coordinatedSchools()->exists()) {
                                    $query->where('national_coordinator_id', $user->id);
                                } elseif ($user->school_id) {
                                    $query->where('id', $user->school_id);
                                }
                                return $query->pluck('name', 'id')->toArray();
                            })
                            ->visible(fn ($get) => $get('type') === 'school')
                            ->searchable(),
                        Select::make('college_id')
                            ->label('Select College Name')
                            ->options(function () {
                                $user = auth()->user();
                                $query = School::where('institute', 'college');
                                if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
                                    // No restriction
                                } elseif ($user->coordinatedSchools()->exists()) {
                                    $query->where('national_coordinator_id', $user->id);
                                } elseif ($user->school_id) {
                                    $query->where('id', $user->school_id);
                                }
                                return $query->pluck('name', 'id')->toArray();
                            })
                            ->visible(fn ($get) => $get('type') === 'college')
                            ->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['type'], fn ($q) => $q->where('institute', $data['type']))
                            ->when($data['school_id'], fn ($q) => $q->where('school_id', $data['school_id']))
                            ->when($data['college_id'], fn ($q) => $q->where('school_id', $data['college_id']));
                    }),
                // SelectFilter::make('class_id')
                //     ->label('Class / Program')
                //     ->options(function () {
                //         return \App\Models\SchoolClass::all()->mapWithKeys(function ($schoolClass) {
                //             return [$schoolClass->id => $schoolClass->name ?? $schoolClass->program ?? 'Unknown'];
                //         })->toArray();
                //     }),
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
