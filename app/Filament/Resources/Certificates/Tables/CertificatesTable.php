<?php

namespace App\Filament\Resources\Certificates\Tables;

  use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Course;
use Filament\Tables\Columns\ImageColumn;
class CertificatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 ImageColumn::make('background')
                    ->label('Background')
                    ->disk('public')
                    ->toggleable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('courses_list')
                    ->label('Courses')
                    ->getStateUsing(fn ($record) => $record->getCoursesList()->pluck('title')->join(', '))
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->getCoursesList()->pluck('title')->join(', '))
                    ->toggleable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('sub_title')
                    ->label('Sub Title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                ImageColumn::make('signature')
                    ->disk('public')
                    ->label('Signature')
                    ->toggleable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn($state) => $state)
                    ->toggleable(),
            ])
           ->filters([
                    SelectFilter::make('course_ids')
                        ->label('Course')
                        ->options(Course::pluck('title', 'id')->toArray())
                        ->query(function (Builder $query, array $data): Builder {
                            if (empty($data['value'])) {
                                return $query;
                            }
                            // Try both string and int to be safe
                            return $query->where(function (Builder $q) use ($data) {
                                $q->whereJsonContains('course_ids', (string) $data['value'])
                                ->orWhereJsonContains('course_ids', (int) $data['value']);
                            });
                        }),

                    SelectFilter::make('type')
                        ->label('Certificate Type')
                        ->query(function (Builder $query, array $data): Builder {
                            if (empty($data['value'])) {
                                return $query;
                            }
                            return $query->where('type', $data['value']);
                        })
                        ->options([
                            'Completion'   => 'Completion',
                            'Participation' => 'Participation',
                            'Appreciation' => 'Appreciation',
                            'Achievement'  => 'Achievement',
                            'Excellence'   => 'Excellence',
                        ]),
                ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
