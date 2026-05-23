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
use Filament\Actions\ActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Models\School;
class NoticesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('institute')
                    ->badge()
                    ->label('Institute Type')
                    ->color(fn(string $state): string => $state === 'school' ? 'info' : 'warning')
                    ->sortable(),
                TextColumn::make('school_ids')
                    ->label('Institutes')
                    ->badge()
                    ->state(function ($record) {
                        if (empty($record->school_ids)) return 'Global';
                        
                        // Cache school names for the request to prevent N+1 queries
                        static $schoolNames = null;
                        if ($schoolNames === null) {
                            $schoolNames = \App\Models\School::pluck('name', 'id');
                        }
                        
                        return collect($record->school_ids)
                            ->map(fn($id) => $schoolNames[$id] ?? null)
                            ->filter()
                            ->toArray();
                    }),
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
                ActionGroup::make([
                    Action::make('export_csv')
                        ->label('CSV')
                        ->icon('heroicon-o-document-text')
                        ->url(fn() => route('export.notices', ['format' => 'csv']))
                        ->openUrlInNewTab(),
                    Action::make('export_excel')
                        ->label('Excel')
                        ->icon('heroicon-o-table-cells')
                        ->url(fn() => route('export.notices', ['format' => 'xlsx']))
                        ->openUrlInNewTab(),
                    Action::make('export_pdf')
                        ->label('PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn() => route('export.notices', ['format' => 'pdf']))
                        ->openUrlInNewTab(),
                ])
                ->label('Download')
                ->icon('heroicon-o-arrow-down-tray')
                ->button()
                ->color('primary'),
            ]);
    }
}
